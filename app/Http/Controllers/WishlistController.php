<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockAlert;
use App\Models\Order;
use App\Models\Wishlist;
use Illuminate\Http\Request;

/**
 * Liste d'envies (clients connectés) et alertes de retour en stock (par téléphone, sans compte).
 */
class WishlistController extends Controller
{
    public function index(Request $request)
    {
        return view('account.wishlist', [
            'products' => Product::active()->with('category')
                ->whereIn('id', Wishlist::where('user_id', $request->user()->id)->pluck('product_id'))
                ->orderBy('name')->paginate(12),
        ]);
    }

    public function toggle(Request $request, Product $product)
    {
        $existing = Wishlist::where('user_id', $request->user()->id)->where('product_id', $product->id)->first();

        if ($existing) {
            $existing->delete();

            return back()->with('succes', $product->name.' a été retiré de vos envies.');
        }

        Wishlist::create(['user_id' => $request->user()->id, 'product_id' => $product->id]);

        return back()->with('succes', $product->name.' est enregistré dans vos envies.');
    }

    public function alert(Request $request, Product $product)
    {
        $data = $request->validate([
            'phone' => ['required', 'string', 'max:25', 'regex:/^[0-9+\s().-]{9,25}$/'],
        ]);

        StockAlert::updateOrCreate(
            ['product_id' => $product->id, 'phone' => Order::normalizePhone($data['phone'])],
            ['notified_at' => null],
        );

        return back()->with('succes', 'C\'est noté : vous recevrez un SMS dès que ce produit sera de retour.');
    }
}
