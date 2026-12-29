<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /** Un client ne peut noter que ce qu'il a commandé : chaque avis est un achat vérifié. */
    public static function peutNoter(?User $user, Product $product): bool
    {
        return $user !== null && Order::where('user_id', $user->id)
            ->where('status', '!=', 'annulee')
            ->whereHas('items', fn ($q) => $q->where('product_id', $product->id))
            ->exists();
    }

    public function store(Request $request, Product $product)
    {
        abort_unless(self::peutNoter($request->user(), $product), 403);

        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'min:10', 'max:1000'],
        ]);

        Review::updateOrCreate(
            ['product_id' => $product->id, 'user_id' => $request->user()->id],
            $data + ['approved' => false],
        );

        return redirect()->to(route('products.show', $product).'#avis')
            ->with('succes', 'Merci ! Votre avis sera publié après vérification.');
    }
}
