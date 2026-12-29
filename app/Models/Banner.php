<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Affiche ou image publicitaire, placée à un emplacement du site
 * (voir la liste dans config/ahma.php → emplacements).
 */
class Banner extends Model
{
    protected $fillable = ['title', 'placement', 'image', 'link', 'starts_at', 'ends_at', 'active', 'position'];

    protected function casts(): array
    {
        return ['active' => 'boolean', 'starts_at' => 'date', 'ends_at' => 'date', 'position' => 'integer'];
    }

    /** Affiches à montrer aujourd'hui pour un emplacement. */
    public static function pour(string $emplacement): Collection
    {
        $aujourdhui = now()->toDateString();

        return self::where('placement', $emplacement)
            ->where('active', true)
            ->where(fn ($q) => $q->whereNull('starts_at')->orWhereDate('starts_at', '<=', $aujourdhui))
            ->where(fn ($q) => $q->whereNull('ends_at')->orWhereDate('ends_at', '>=', $aujourdhui))
            ->orderBy('position')->orderByDesc('id')->get();
    }

    public function imageUrl(): string
    {
        return asset('uploads/'.$this->image);
    }

    public function placementLabel(): string
    {
        return config('ahma.emplacements')[$this->placement]['label'] ?? $this->placement;
    }

    /** L'affiche est-elle visible aujourd'hui ? */
    public function visible(): bool
    {
        $jour = now()->startOfDay();

        return $this->active
            && (! $this->starts_at || $this->starts_at->lte($jour))
            && (! $this->ends_at || $this->ends_at->gte($jour));
    }
}
