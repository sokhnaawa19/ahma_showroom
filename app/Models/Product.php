<?php

namespace App\Models;

use App\Support\Pricing;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'name', 'slug', 'brand', 'summary', 'specs', 'price_cash',
        'promo_price', 'promo_ends_at', 'credit_available', 'woyofal_month', 'warranty_months', 'stock', 'featured', 'active', 'image',
    ];

    protected function casts(): array
    {
        return [
            'specs' => 'array',
            'price_cash' => 'integer',
            'promo_price' => 'integer',
            'promo_ends_at' => 'date',
            'woyofal_month' => 'integer',
            'warranty_months' => 'integer',
            'stock' => 'integer',
            'credit_available' => 'boolean',
            'featured' => 'boolean',
            'active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('active', true);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Prix réellement payé au comptant, en tenant compte d'une promotion en cours (version SQL de prix()).
     * Le « ? » reçoit la date du jour.
     */
    public const PRIX_SQL = '(CASE WHEN promo_price IS NOT NULL AND promo_price < price_cash AND (promo_ends_at IS NULL OR promo_ends_at >= ?) THEN promo_price ELSE price_cash END)';

    public function images(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(ProductImage::class);
    }

    /** Une promotion est-elle en cours sur ce produit ? */
    public function enPromo(): bool
    {
        return $this->promo_price !== null
            && $this->promo_price < $this->price_cash
            && (! $this->promo_ends_at || $this->promo_ends_at->copy()->endOfDay()->isFuture());
    }

    /** Prix comptant à payer aujourd'hui : le prix promotionnel s'il y en a un, sinon le prix normal. */
    public function prix(): int
    {
        return $this->enPromo() ? $this->promo_price : $this->price_cash;
    }

    /** Réduction en pourcentage pendant une promotion (0 sinon). */
    public function remise(): int
    {
        return $this->enPromo() ? (int) round(100 - $this->promo_price * 100 / $this->price_cash) : 0;
    }

    /** Toutes les photos : la principale, puis les photos supplémentaires. */
    public function galerie(): array
    {
        return array_values(array_filter(array_merge(
            [$this->imageUrl()],
            $this->images->map(fn (ProductImage $image) => $image->url())->all(),
        )));
    }

    /** Le paiement progressif est-il proposé sur ce produit ? */
    public function creditPossible(): bool
    {
        return $this->credit_available && Pricing::creditPossible($this->prix());
    }

    /** Adresse de la photo, ou null si le produit n'en a pas encore. */
    public function imageUrl(): ?string
    {
        return $this->image ? asset('uploads/'.$this->image) : null;
    }
}
