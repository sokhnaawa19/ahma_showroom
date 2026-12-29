<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Order;
use App\Support\Notifier;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $status = (string) $request->query('statut');
        $statuses = config('ahma.statuts');

        return view('admin.orders.index', [
            'orders' => Order::query()
                ->when(isset($statuses[$status]), fn ($q) => $q->where('status', $status))
                ->latest()->paginate(25)->withQueryString(),
            'status' => $status,
            'statuses' => $statuses,
            'stats' => [
                'nouvelles' => Order::where('status', 'nouvelle')->count(),
                'en_cours' => Order::whereIn('status', ['confirmee', 'preparation', 'livraison'])->count(),
                'a_encaisser' => (int) Order::whereNotIn('status', ['annulee'])->sum('total')
                    - (int) Order::whereNotIn('status', ['annulee'])->sum('amount_paid'),
                'messages' => ContactMessage::where('handled', false)->count(),
            ],
        ]);
    }

    public function show(Order $order)
    {
        return view('admin.orders.show', [
            'order' => $order->load(['items', 'payments']),
            'statuses' => config('ahma.statuts'),
        ]);
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(config('ahma.statuts')))],
            'amount_paid' => ['required', 'integer', 'min:0', 'max:'.$order->total],
        ]);

        $ancien = $order->status;
        $order->update($data);

        if ($order->status !== $ancien) {
            Notifier::statutChange($order);
        }

        return redirect()->route('admin.orders.show', $order)->with('succes', 'Commande mise à jour.');
    }
}
