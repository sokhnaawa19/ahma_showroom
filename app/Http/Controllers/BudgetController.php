<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Support\Pricing;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class BudgetController extends Controller
{
    /** Bornes du curseur de budget, selon le rythme de paiement (en FCFA). */
    public const RYTHMES = [
        'jour' => ['min' => 250, 'max' => 5000, 'pas' => 250, 'defaut' => 1000],
        'semaine' => ['min' => 1000, 'max' => 35000, 'pas' => 500, 'defaut' => 7000],
        'mois' => ['min' => 5000, 'max' => 150000, 'pas' => 5000, 'defaut' => 30000],
    ];

    public function __invoke(Request $request)
    {
        $rhythm = (string) $request->query('rythme', 'mois');
        $rhythm = isset(self::RYTHMES[$rhythm]) ? $rhythm : 'mois';
        $range = self::RYTHMES[$rhythm];

        $amount = (int) $request->query('montant', $range['defaut']);
        $amount = max($range['min'], min($range['max'], $amount));

        $categories = Category::orderBy('position')->get();
        $current = $categories->firstWhere('slug', (string) $request->query('categorie'));

        $products = Product::active()->with('category')
            ->when($current, fn ($q) => $q->where('category_id', $current->id))
            ->orderByDesc('price_cash')->get()
            ->filter(fn (Product $p) => $p->creditPossible() && Pricing::aPartirDe($p->prix(), $rhythm) <= $amount)
            ->values();

        // La liste est filtrée par le calcul des échéances : on la découpe en pages ici.
        $parPage = 12;
        $page = max(1, (int) $request->query('page', 1));
        $products = new LengthAwarePaginator(
            $products->forPage($page, $parPage)->values(),
            $products->count(),
            $parPage,
            $page,
            ['path' => route('budget'), 'query' => $request->except('page')],
        );

        return view('budget', [
            'rhythm' => $rhythm,
            'amount' => $amount,
            'ranges' => self::RYTHMES,
            'categories' => $categories,
            'current' => $current,
            'products' => $products,
        ]);
    }
}
