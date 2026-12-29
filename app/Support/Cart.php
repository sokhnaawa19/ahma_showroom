<?php

namespace App\Support;

use App\Models\Coupon;
use App\Models\Product;
use App\Models\SavedCart;
use Illuminate\Support\Collection;

/**
 * Panier enregistré dans la session du visiteur : [id du produit => quantité].
 */
class Cart
{
    private const KEY = 'panier';

    public const MAX_PAR_PRODUIT = 5;

    public static function raw(): array
    {
        return session(self::KEY, []);
    }

    public static function add(Product $product, int $quantity = 1): void
    {
        $cart = self::raw();
        $cart[$product->id] = self::clamp(($cart[$product->id] ?? 0) + $quantity, $product);
        self::save($cart);
    }

    public static function set(Product $product, int $quantity): void
    {
        $cart = self::raw();

        if ($quantity < 1) {
            unset($cart[$product->id]);
        } else {
            $cart[$product->id] = self::clamp($quantity, $product);
        }

        self::save($cart);
    }

    public static function clear(): void
    {
        session()->forget([self::KEY, 'code_promo']);

        if (auth()->check()) {
            SavedCart::where('user_id', auth()->id())->delete();
        }
    }

    public static function count(): int
    {
        return (int) array_sum(self::raw());
    }

    /**
     * Lignes du panier avec les produits à jour (prix relus en base).
     *
     * @return Collection<int, object{product: Product, quantity: int, total: int}>
     */
    public static function lines(): Collection
    {
        $cart = self::raw();

        if ($cart === []) {
            return collect();
        }

        return Product::active()->with('category')->whereIn('id', array_keys($cart))->get()
            ->map(fn (Product $product) => (object) [
                'product' => $product,
                'quantity' => (int) $cart[$product->id],
                'total' => $product->prix() * (int) $cart[$product->id],
            ])->values();
    }

    public static function subtotal(Collection $lines): int
    {
        return (int) $lines->sum('total');
    }

    /** Code promo saisi par le client, s'il est toujours valable pour ce panier. */
    public static function coupon(Collection $lines): ?Coupon
    {
        $code = session('code_promo');

        if (! $code) {
            return null;
        }

        $coupon = Coupon::where('code', $code)->first();

        if (! $coupon || $coupon->refus(self::subtotal($lines)) !== null) {
            return null;
        }

        return $coupon;
    }

    /** Remise du code promo, en FCFA. */
    public static function discount(Collection $lines): int
    {
        return self::coupon($lines)?->montant(self::subtotal($lines)) ?? 0;
    }

    /** Montant à payer au comptant après remise : c'est la base du calcul des façons d'acheter. */
    public static function base(Collection $lines): int
    {
        return self::subtotal($lines) - self::discount($lines);
    }

    /** Le paiement progressif est-il possible pour tout le panier ? */
    public static function creditPossible(Collection $lines): bool
    {
        return $lines->isNotEmpty()
            && $lines->every(fn ($line) => $line->product->credit_available)
            && Pricing::creditPossible(self::base($lines));
    }

    /**
     * Enregistre le panier dans la session et, pour un client connecté, en base :
     * cela permet de lui rappeler un panier oublié.
     */
    private static function save(array $cart): void
    {
        session([self::KEY => $cart]);

        if (! auth()->check()) {
            return;
        }

        if ($cart === []) {
            SavedCart::where('user_id', auth()->id())->delete();
        } else {
            SavedCart::updateOrCreate(['user_id' => auth()->id()], ['items' => $cart, 'reminded_at' => null]);
        }
    }

    private static function clamp(int $quantity, Product $product): int
    {
        return max(1, min($quantity, self::MAX_PAR_PRODUIT, max(1, $product->stock)));
    }
}
