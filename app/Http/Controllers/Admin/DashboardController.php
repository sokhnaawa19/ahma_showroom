<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;

/**
 * Tableau de bord : ventes, encaissements, retards de paiement, stock.
 */
class DashboardController extends Controller
{
    public function __invoke()
    {
        $valides = fn () => Order::where('status', '!=', 'annulee');
        $depuis = now()->subDays(29)->startOfDay();

        // Commandes des 30 derniers jours, regroupées par jour.
        $recentes = $valides()->where('created_at', '>=', $depuis)->get(['created_at', 'total', 'mode']);
        $jours = [];
        for ($i = 13; $i >= 0; $i--) {
            $jour = now()->subDays($i);
            $jours[$jour->toDateString()] = ['label' => $jour->format('d/m'), 'montant' => 0, 'nombre' => 0];
        }
        foreach ($recentes as $order) {
            $cle = $order->created_at->toDateString();
            if (isset($jours[$cle])) {
                $jours[$cle]['montant'] += $order->total;
                $jours[$cle]['nombre']++;
            }
        }

        // Paiements progressifs en cours : qui est en retard, et de combien.
        $credits = $valides()->where('mode', 'credit')->whereColumn('amount_paid', '<', 'total')->get();
        $retards = $credits->filter(fn (Order $order) => $order->lateAmount() > 0)
            ->sortByDesc(fn (Order $order) => $order->lateAmount())->values();
        $attendu = (int) $credits->sum(fn (Order $order) => $order->expectedPaid());

        $total = (int) $valides()->sum('total');
        $encaisse = (int) $valides()->sum('amount_paid');

        return view('admin.dashboard', [
            'jours' => array_values($jours),
            'maximum' => max(1, max(array_column($jours, 'montant'))),
            'stats' => [
                'commandes_30j' => $recentes->count(),
                'montant_30j' => (int) $recentes->sum('total'),
                'panier_moyen' => $recentes->count() ? (int) round($recentes->avg('total')) : 0,
                'encaisse' => $encaisse,
                'reste' => $total - $encaisse,
                'retard' => (int) $retards->sum(fn (Order $order) => $order->lateAmount()),
                'taux_retard' => $attendu > 0 ? round($retards->sum(fn (Order $order) => $order->lateAmount()) * 100 / $attendu, 1) : 0.0,
                'a_confirmer' => Order::where('status', 'nouvelle')->count(),
                'messages' => ContactMessage::where('handled', false)->count(),
                'avis' => Review::where('approved', false)->count(),
            ],
            'modes' => collect(Order::MODES)->map(fn ($label, $mode) => [
                'label' => $label,
                'nombre' => $recentes->where('mode', $mode)->count(),
            ])->values(),
            'retards' => $retards->take(10),
            'meilleurs' => OrderItem::selectRaw('name, SUM(quantity) as quantite, SUM(quantity * unit_price) as montant')
                ->whereHas('order', fn ($q) => $q->where('status', '!=', 'annulee')->where('created_at', '>=', $depuis))
                ->groupBy('name')->orderByDesc('quantite')->take(5)->get(),
            'stockBas' => Product::active()->where('stock', '<=', 2)->orderBy('stock')->take(8)->get(),
        ]);
    }
}
