<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Code promo : une remise en pourcentage ou en FCFA sur le prix comptant du panier. */
class Coupon extends Model
{
    protected $fillable = ['code', 'type', 'value', 'min_amount', 'ends_at', 'max_uses', 'used', 'active'];

    protected function casts(): array
    {
        return ['value' => 'integer', 'min_amount' => 'integer', 'max_uses' => 'integer', 'used' => 'integer', 'active' => 'boolean', 'ends_at' => 'date'];
    }

    /** Renvoie null si le code est utilisable pour ce montant, sinon la raison du refus. */
    public function refus(int $sousTotal): ?string
    {
        return match (true) {
            ! $this->active => 'Ce code promo n\'est plus actif.',
            $this->ends_at && $this->ends_at->copy()->endOfDay()->isPast() => 'Ce code promo a expiré.',
            $this->max_uses !== null && $this->used >= $this->max_uses => 'Ce code promo a déjà été utilisé le nombre de fois prévu.',
            $sousTotal < $this->min_amount => 'Ce code est valable à partir de '.fcfa($this->min_amount).' d\'achat.',
            default => null,
        };
    }

    /** Montant de la remise, arrondi à 50 FCFA, jamais supérieur au panier. */
    public function montant(int $sousTotal): int
    {
        $remise = $this->type === 'pourcentage'
            ? (int) (floor($sousTotal * min(100, $this->value) / 100 / 50) * 50)
            : $this->value;

        return max(0, min($remise, $sousTotal));
    }

    public function libelle(): string
    {
        return $this->type === 'pourcentage' ? '-'.$this->value.' %' : '-'.fcfa($this->value);
    }
}
