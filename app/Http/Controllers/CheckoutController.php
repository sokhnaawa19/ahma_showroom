<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Support\Cart;
use App\Support\Notifier;
use App\Support\PaymentGateway;
use App\Support\Pricing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function show()
    {
        $lines = Cart::lines();

        if ($lines->isEmpty()) {
            return redirect()->route('cart.index');
        }

        $subtotal = Cart::subtotal($lines);
        $discount = Cart::discount($lines);
        $base = $subtotal - $discount;
        $credit = Cart::creditPossible($lines);
        $preferences = session('preferences', []);
        $mode = $preferences['mode'] ?? 'comptant';

        if ($mode === 'credit' && ! $credit) {
            $mode = 'comptant';
        }

        return view('checkout', [
            'lines' => $lines,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'base' => $base,
            'creditPossible' => $credit,
            'mode' => $mode,
            'plan' => Pricing::plan(
                $base,
                isset($preferences['deposit_pct']) ? (int) $preferences['deposit_pct'] : null,
                isset($preferences['duration']) ? (int) $preferences['duration'] : null,
                $preferences['rhythm'] ?? null,
            ),
            'epargne' => Pricing::epargne($base),
            'user' => request()->user(),
        ]);
    }

    public function store(Request $request)
    {
        $lines = Cart::lines();

        if ($lines->isEmpty()) {
            return redirect()->route('cart.index');
        }

        $data = $request->validate([
            'customer_name' => ['required', 'string', 'min:3', 'max:120'],
            'phone' => ['required', 'string', 'max:25', 'regex:/^[0-9+\s().-]{9,25}$/'],
            'email' => ['nullable', 'email', 'max:150'],
            'zone' => ['required', Rule::in(array_keys(config('ahma.zones')))],
            'address' => ['required', 'string', 'min:5', 'max:500'],
            'mode' => ['required', Rule::in(array_keys(Order::MODES))],
            'payment_method' => ['required', Rule::in(array_keys(config('ahma.paiements')))],
            'deposit_pct' => ['nullable', 'integer'],
            'duration' => ['nullable', 'integer'],
            'rhythm' => ['nullable', 'string', 'max:10'],
            'note' => ['nullable', 'string', 'max:1000'],
            'conditions' => ['accepted'],
        ]);

        $phone = Order::normalizePhone($data['phone']);

        if (strlen($phone) < 9) {
            throw ValidationException::withMessages(['phone' => 'Ce numéro de téléphone semble incomplet.']);
        }

        if ($data['mode'] !== 'comptant' && $data['payment_method'] === 'livraison') {
            throw ValidationException::withMessages([
                'payment_method' => 'Le premier versement se règle par Wave ou Orange Money.',
            ]);
        }

        if ($data['mode'] === 'credit' && ! Cart::creditPossible($lines)) {
            throw ValidationException::withMessages([
                'mode' => 'Le paiement progressif n\'est pas disponible pour ce panier. Choisissez le comptant ou l\'épargne-achat.',
            ]);
        }

        $subtotal = Cart::subtotal($lines);
        $coupon = Cart::coupon($lines);
        $discount = Cart::discount($lines);
        $base = $subtotal - $discount;   // montant comptant après remise
        $delivery = (int) config('ahma.zones')[$data['zone']]['frais'];

        $order = [
            'user_id' => $request->user()?->id,
            'customer_name' => $data['customer_name'],
            'phone' => $phone,
            'email' => $data['email'] ?? null,
            'zone' => $data['zone'],
            'address' => $data['address'],
            'mode' => $data['mode'],
            'payment_method' => $data['payment_method'],
            'note' => $data['note'] ?? null,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'coupon_code' => $coupon?->code,
            'delivery_fee' => $delivery,
            'credit_fee' => 0,
            'total' => $base + $delivery,
            'due_now' => $base + $delivery,
            'status' => 'nouvelle',
        ];

        if ($data['mode'] === 'epargne') {
            $order['due_now'] = Pricing::epargne($base)['premier_versement'];
        }

        if ($data['mode'] === 'credit') {
            $plan = Pricing::plan(
                $base,
                isset($data['deposit_pct']) ? (int) $data['deposit_pct'] : null,
                isset($data['duration']) ? (int) $data['duration'] : null,
                $data['rhythm'] ?? null,
            );

            $order = array_merge($order, [
                'credit_fee' => $plan['frais'],
                'total' => $plan['total'] + $delivery,
                'due_now' => $plan['apport'] + $delivery,
                'deposit_pct' => $plan['apport_pct'],
                'duration' => $plan['duree'],
                'rhythm' => $plan['rythme'],
                'installment' => $plan['echeance'],
                'installments_count' => $plan['nombre'],
            ]);
        }

        $created = DB::transaction(function () use ($order, $lines, $coupon) {
            foreach ($lines as $line) {
                $product = Product::whereKey($line->product->id)->lockForUpdate()->first();

                if (! $product || $product->stock < $line->quantity) {
                    throw ValidationException::withMessages([
                        'panier' => 'Il ne reste plus assez de « '.$line->product->name.' » en stock. Modifiez la quantité dans votre panier.',
                    ]);
                }

                $product->decrement('stock', $line->quantity);
            }

            $created = Order::create($order + ['reference' => Order::newReference()]);

            foreach ($lines as $line) {
                $created->items()->create([
                    'product_id' => $line->product->id,
                    'name' => $line->product->name,
                    'unit_price' => $line->product->prix(),
                    'quantity' => $line->quantity,
                ]);
            }

            $coupon?->increment('used');

            return $created;
        });

        Cart::clear();
        session()->forget('preferences');
        session(['derniere_commande' => $created->reference]);

        Notifier::commandeRecue($created);

        // Paiement en ligne tout de suite, si une passerelle est réglée pour ce moyen de paiement.
        if (PaymentGateway::enLigne($created->payment_method)) {
            $url = PaymentGateway::demarrer($created, $created->due_now);

            if ($url) {
                return redirect()->away($url);
            }
        }

        return redirect()->route('checkout.done', $created);
    }

    public function done(Order $order)
    {
        // La page de confirmation n'est visible que par la personne qui vient de commander.
        if (session('derniere_commande') !== $order->reference) {
            return redirect()->route('tracking');
        }

        return view('orders.confirmation', ['order' => $order->load('items')]);
    }
}
