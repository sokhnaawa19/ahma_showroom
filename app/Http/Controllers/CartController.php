<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Product;
use App\Support\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $lines = Cart::lines();

        return view('cart', [
            'lines' => $lines,
            'subtotal' => Cart::subtotal($lines),
            'coupon' => Cart::coupon($lines),
            'discount' => Cart::discount($lines),
            'base' => Cart::base($lines),
            'creditPossible' => Cart::creditPossible($lines),
        ]);
    }

    public function add(Request $request)
    {
        $data = $request->validate([
            'product' => ['required', 'integer'],
            'mode' => ['nullable', 'in:comptant,epargne,credit'],
            'deposit_pct' => ['nullable', 'integer'],
            'duration' => ['nullable', 'integer'],
            'rhythm' => ['nullable', 'string', 'max:10'],
            'suite' => ['nullable', 'in:panier,commande'],
        ]);

        $product = Product::active()->findOrFail($data['product']);

        if ($product->stock < 1) {
            return back()->with('erreur', 'Ce produit est en rupture pour le moment. Écrivez-nous sur WhatsApp pour connaître la date de retour.');
        }

        Cart::add($product);

        // On retient la façon d'acheter choisie sur la fiche produit pour la proposer à la commande.
        if (! empty($data['mode'])) {
            session(['preferences' => [
                'mode' => $data['mode'],
                'deposit_pct' => $data['deposit_pct'] ?? null,
                'duration' => $data['duration'] ?? null,
                'rhythm' => $data['rhythm'] ?? null,
            ]]);
        }

        if (($data['suite'] ?? '') === 'commande') {
            return redirect()->route('checkout.show');
        }

        return redirect()->route('cart.index')->with('succes', $product->name.' a été ajouté à votre panier.');
    }

    /** Le client saisit (ou retire) un code promo. */
    public function coupon(Request $request)
    {
        if ($request->boolean('retirer')) {
            session()->forget('code_promo');

            return redirect()->route('cart.index');
        }

        $data = $request->validate(['code' => ['required', 'string', 'max:40']]);
        $code = strtoupper(trim($data['code']));
        $coupon = Coupon::where('code', $code)->first();
        $refus = $coupon ? $coupon->refus(Cart::subtotal(Cart::lines())) : 'Ce code promo n\'existe pas.';

        if ($refus !== null) {
            return back()->withErrors(['code' => $refus])->withInput();
        }

        session(['code_promo' => $code]);

        return redirect()->route('cart.index')->with('succes', 'Code promo appliqué : '.$coupon->libelle().'.');
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:0', 'max:'.Cart::MAX_PAR_PRODUIT]]);

        Cart::set($product, (int) $data['quantity']);

        return redirect()->route('cart.index');
    }

    public function remove(Product $product)
    {
        Cart::set($product, 0);

        return redirect()->route('cart.index')->with('succes', $product->name.' a été retiré du panier.');
    }
}
