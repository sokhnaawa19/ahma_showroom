<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\StockAlert;
use App\Support\Notifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $recherche = trim((string) $request->query('q'));

        return view('admin.products.index', [
            'products' => Product::with('category')
                ->when($recherche !== '', fn ($q) => $q->where(fn ($q) => $q->where('name', 'like', '%'.$recherche.'%')->orWhere('brand', 'like', '%'.$recherche.'%')))
                ->orderBy('category_id')->orderBy('price_cash')->paginate(25)->withQueryString(),
            'recherche' => $recherche,
        ]);
    }

    public function create()
    {
        return view('admin.products.form', [
            'product' => new Product(['credit_available' => true, 'active' => true, 'warranty_months' => 12, 'stock' => 1]),
            'categories' => Category::orderBy('position')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        $slug = Str::slug($data['name']) ?: 'produit';
        $data['slug'] = Product::where('slug', $slug)->exists() ? $slug.'-'.Str::lower(Str::random(4)) : $slug;

        $product = Product::create($data);
        $this->photosSupplementaires($request, $product);

        return redirect()->route('admin.products.index')->with('succes', 'Produit ajouté.');
    }

    public function edit(Product $product)
    {
        return view('admin.products.form', [
            'product' => $product->load('images'),
            'categories' => Category::orderBy('position')->get(),
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $enRupture = $product->stock < 1;
        $product->update($this->validated($request, $product));
        $this->photosSupplementaires($request, $product);

        // Le produit revient en stock : on prévient par SMS les clients qui l'avaient demandé.
        if ($enRupture && $product->stock > 0) {
            foreach (StockAlert::where('product_id', $product->id)->whereNull('notified_at')->get() as $alert) {
                Notifier::retourEnStock($alert->phone, $product);
                $alert->update(['notified_at' => now()]);
            }
        }

        return redirect()->route('admin.products.index')->with('succes', 'Produit mis à jour.');
    }

    public function destroyImage(Product $product, ProductImage $image)
    {
        abort_unless($image->product_id === $product->id, 404);

        Storage::disk('uploads')->delete($image->path);
        $image->delete();

        return back()->with('succes', 'Photo supprimée.');
    }

    private function photosSupplementaires(Request $request, Product $product): void
    {
        foreach ((array) $request->file('photos', []) as $photo) {
            $product->images()->create(['path' => $photo->store('produits', 'uploads')]);
        }
    }

    public function destroy(Product $product)
    {
        foreach ($product->images as $image) {
            Storage::disk('uploads')->delete($image->path);
        }

        if ($product->image) {
            Storage::disk('uploads')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('succes', 'Produit supprimé.');
    }

    private function validated(Request $request, ?Product $product = null): array
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'brand' => ['nullable', 'string', 'max:80'],
            'summary' => ['nullable', 'string', 'max:500'],
            'specs_text' => ['nullable', 'string', 'max:2000'],
            'price_cash' => ['required', 'integer', 'min:500', 'max:50000000'],
            'promo_price' => ['nullable', 'integer', 'min:500', 'lt:price_cash'],
            'promo_ends_at' => ['nullable', 'date'],
            'photos' => ['nullable', 'array', 'max:8'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'woyofal_month' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'warranty_months' => ['required', 'integer', 'min:0', 'max:120'],
            'stock' => ['required', 'integer', 'min:0', 'max:100000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        // Caractéristiques : une par ligne, au format « Nom : valeur ».
        $specs = [];
        foreach (preg_split('/\R/', (string) ($data['specs_text'] ?? '')) as $line) {
            if (str_contains($line, ':')) {
                [$label, $value] = array_map('trim', explode(':', $line, 2));
                if ($label !== '' && $value !== '') {
                    $specs[$label] = $value;
                }
            }
        }

        $data['specs'] = $specs;
        $data['credit_available'] = $request->boolean('credit_available');
        $data['featured'] = $request->boolean('featured');
        $data['active'] = $request->boolean('active');

        if ($request->hasFile('photo')) {
            if ($product?->image) {
                Storage::disk('uploads')->delete($product->image);
            }
            $data['image'] = $request->file('photo')->store('produits', 'uploads');
        }

        unset($data['specs_text'], $data['photo'], $data['photos']);

        return $data;
    }
}
