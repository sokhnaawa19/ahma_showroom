<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Throwable;

/**
 * Textes et coordonnées modifiables depuis Administration → Textes.
 * La liste des textes modifiables est dans config/ahma.php → textes.
 */
class Setting extends Model
{
    protected $primaryKey = 'key';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['key', 'value'];

    private static ?array $cache = null;

    /** Toutes les valeurs enregistrées, lues une seule fois par page. */
    public static function tous(): array
    {
        if (self::$cache === null) {
            try {
                self::$cache = self::pluck('value', 'key')->filter(fn ($v) => $v !== null && $v !== '')->all();
            } catch (Throwable) {
                self::$cache = []; // base pas encore installée : on garde les textes par défaut
            }
        }

        return self::$cache;
    }

    public static function oublier(): void
    {
        self::$cache = null;
    }
}
