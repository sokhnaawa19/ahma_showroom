<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'reference', 'user_id', 'customer_name', 'phone', 'zone', 'address', 'mode', 'payment_method',
        'email', 'discount', 'coupon_code', 'reminded_at', 'subtotal', 'credit_fee', 'delivery_fee', 'total', 'due_now', 'deposit_pct', 'duration',
        'rhythm', 'installment', 'installments_count', 'amount_paid', 'status', 'note',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'integer', 'credit_fee' => 'integer', 'delivery_fee' => 'integer',
            'total' => 'integer', 'due_now' => 'integer', 'deposit_pct' => 'integer',
            'duration' => 'integer', 'installment' => 'integer', 'installments_count' => 'integer',
            'amount_paid' => 'integer', 'discount' => 'integer', 'reminded_at' => 'datetime',
        ];
    }

    public const MODES = [
        'comptant' => 'Comptant',
        'epargne' => 'Épargne-achat',
        'credit' => 'Paiement progressif',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function getRouteKeyName(): string
    {
        return 'reference';
    }

    public function modeLabel(): string
    {
        return self::MODES[$this->mode] ?? $this->mode;
    }

    public function statusLabel(): string
    {
        return config('ahma.statuts')[$this->status] ?? $this->status;
    }

    public function remaining(): int
    {
        return max(0, $this->total - $this->amount_paid);
    }

    /**
     * Montant qui devrait déjà être payé aujourd'hui pour un paiement progressif :
     * l'apport, plus une échéance par période écoulée depuis la commande.
     */
    public function expectedPaid(): int
    {
        if ($this->mode !== 'credit' || ! $this->installment || in_array($this->status, ['nouvelle', 'annulee'], true)) {
            return 0;
        }

        $debut = $this->created_at ?? now();
        $periodes = match ($this->rhythm) {
            'jour' => (int) $debut->diffInDays(now()),
            'semaine' => (int) $debut->diffInWeeks(now()),
            default => (int) $debut->diffInMonths(now()),
        };

        return (int) min($this->total, $this->due_now + $periodes * $this->installment);
    }

    /** Retard de paiement en FCFA (0 si le client est à jour). */
    public function lateAmount(): int
    {
        return max(0, $this->expectedPaid() - $this->amount_paid);
    }

    /** Part déjà payée, de 0 à 100. */
    public function paidPercent(): int
    {
        return $this->total > 0 ? (int) min(100, floor($this->amount_paid * 100 / $this->total)) : 0;
    }

    /** Numéro réduit aux chiffres, sans l'indicatif du Sénégal : sert à retrouver une commande. */
    public static function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone);
        $digits = preg_replace('/^00/', '', $digits);

        return strlen($digits) === 12 && str_starts_with($digits, '221') ? substr($digits, 3) : $digits;
    }

    public static function newReference(): string
    {
        do {
            $reference = 'AH-'.substr(str_shuffle(str_repeat('ABCDEFGHJKLMNPQRSTUVWXYZ23456789', 3)), 0, 6);
        } while (self::where('reference', $reference)->exists());

        return $reference;
    }
}
