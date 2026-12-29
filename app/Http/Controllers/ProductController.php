<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Support\Pricing;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::orderBy('position')->get();
        $current = $categories->firstWhere('slug', (string) $request->query('categorie'));
        $search = trim((string) $request->query('q'));
        $sort = (string) $request->query('tri');
        $brand = trim((string) $request->query('marque'));
        $min = max(0, (int) $request->query('prix_min'));
        $max = max(0, (int) $request->query('prix_max'));
        $promo = $request->boolean('promo');
        $specs = array_filter((array) $request->query('c', []), fn ($v) => is_string($v) && $v !== '');
        $today = now()->toDateString();

        $query = Product::active()->with('category');

        if ($current) {
            $query->where('category_id', $current->id);
        }

        if ($search !== '') {
            $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $search).'%';
            $query->where(fn ($q) => $q->where('name', 'like', $like)
                ->orWhere('brand', 'like', $like)
                ->orWhere('summary', 'like', $like));
        }

        // Marques et caractéristiques proposées dans les filtres : celles de la catégorie affichée.
        $pool = (clone $query)->get(['id', 'brand', 'specs']);
        $brands = $pool->pluck('brand')->filter()->unique()->sort()->values();
        $facets = $current ? $this->facets($pool) : [];

        if ($brand !== '') {
            $query->where('brand', $brand);
        }
        if ($min > 0) {
            $query->whereRaw(Product::PRIX_SQL.' >= ?', [$today, $min]);
        }
        if ($max > 0) {
            $query->whereRaw(Product::PRIX_SQL.' <= ?', [$today, $max]);
        }
        if ($promo) {
            $query->whereRaw(Product::PRIX_SQL.' < price_cash', [$today]);
        }

        match ($sort) {
            'prix-croissant' => $query->orderByRaw(Product::PRIX_SQL.' asc', [$today]),
            'prix-decroissant' => $query->orderByRaw(Product::PRIX_SQL.' desc', [$today]),
            default => $query->orderBy('category_id')->orderByRaw(Product::PRIX_SQL.' asc', [$today]),
        };

        // Les caractéristiques sont enregistrées en texte libre : on les filtre après la requête.
        $found = $query->get()->filter(function (Product $product) use ($specs) {
            foreach ($specs as $label => $value) {
                if (($product->specs[$label] ?? null) !== $value) {
                    return false;
                }
            }

            return true;
        })->values();

        $perPage = 12;
        $page = max(1, (int) $request->query('page', 1));

        return view('products.index', [
            'products' => new LengthAwarePaginator(
                $found->forPage($page, $perPage)->values(), $found->count(), $perPage, $page,
                ['path' => route('products.index'), 'query' => $request->except('page')],
            ),
            'categories' => $categories,
            'current' => $current,
            'search' => $search,
            'sort' => $sort,
            'brands' => $brands,
            'facets' => $facets,
            'filters' => ['marque' => $brand, 'prix_min' => $min ?: '', 'prix_max' => $max ?: '', 'promo' => $promo, 'c' => $specs],
            'filtersCount' => ($brand !== '' ? 1 : 0) + ($min > 0 || $max > 0 ? 1 : 0) + ($promo ? 1 : 0) + count($specs),
        ]);
    }

    /**
     * Caractéristiques utilisables comme filtres : celles qui prennent entre 2 et 8 valeurs dans la catégorie.
     *
     * @return array<string, list<string>>
     */
    private function facets($products): array
    {
        $values = [];

        foreach ($products as $product) {
            foreach ((array) $product->specs as $label => $value) {
                $values[$label][(string) $value] = true;
            }
        }

        $facets = [];
        foreach ($values as $label => $set) {
            if (count($set) >= 2 && count($set) <= 8) {
                $list = array_map('strval', array_keys($set));
                sort($list, SORT_NATURAL);
                $facets[$label] = $list;
            }
        }

        return array_slice($facets, 0, 4, true);
    }

    public function show(Product $product)
    {
        abort_unless($product->active, 404);

        $product->load(['category', 'images']);
        $credit = $product->creditPossible();
        $reviews = $product->reviews()->where('approved', true)->with('user')->latest()->take(30)->get();
        $moyenne = $reviews->isNotEmpty() ? round($reviews->avg('rating'), 1) : null;

        return view('products.show', [
            'product' => $product,
            'galerie' => $product->galerie(),
            'enEnvie' => request()->user() ? \App\Models\Wishlist::where('user_id', request()->user()->id)->where('product_id', $product->id)->exists() : false,
            'reviews' => $reviews,
            'moyenne' => $moyenne,
            'peutNoter' => ReviewController::peutNoter(request()->user(), $product),
            // Données lues par Google pour afficher le prix et le stock dans ses résultats.
            'donnees' => [
                '@context' => 'https://schema.org',
                '@graph' => [
                    array_filter([
                        '@type' => 'Product',
                        'name' => $product->name,
                        'description' => $product->summary,
                        'sku' => 'AH-'.$product->id,
                        'category' => $product->category->name,
                        'image' => $product->imageUrl(),
                        'brand' => $product->brand ? ['@type' => 'Brand', 'name' => $product->brand] : null,
                        'aggregateRating' => $moyenne ? ['@type' => 'AggregateRating', 'ratingValue' => $moyenne, 'reviewCount' => $reviews->count()] : null,
                        'offers' => [
                            '@type' => 'Offer',
                            'url' => route('products.show', $product),
                            'price' => $product->prix(),
                            'priceCurrency' => 'XOF',
                            'availability' => 'https://schema.org/'.($product->stock > 0 ? 'InStock' : 'OutOfStock'),
                            'itemCondition' => 'https://schema.org/NewCondition',
                            'seller' => ['@type' => 'Organization', 'name' => 'Ahma Showroom'],
                        ],
                    ]),
                    [
                        '@type' => 'BreadcrumbList',
                        'itemListElement' => [
                            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Accueil', 'item' => route('home')],
                            ['@type' => 'ListItem', 'position' => 2, 'name' => $product->category->name, 'item' => route('products.index', ['categorie' => $product->category->slug])],
                            ['@type' => 'ListItem', 'position' => 3, 'name' => $product->name],
                        ],
                    ],
                ],
            ],
            'credit' => $credit,
            'plan' => $credit ? Pricing::plan($product->prix()) : null,
            'epargne' => Pricing::epargne($product->prix()),
            'related' => Product::active()->with('category')
                ->where('category_id', $product->category_id)
                ->where('id', '!=', $product->id)
                ->orderBy('price_cash')->take(4)->get(),
        ]);
    }
}
