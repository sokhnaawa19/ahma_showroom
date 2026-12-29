<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Throwable;

/** Note vocale lue par le site (un fichier par emplacement et par langue). */
class VoiceNote extends Model
{
    public const LANGUES = ['wo' => 'Wolof', 'fr' => 'Français'];

    protected $fillable = ['placement', 'lang', 'path', 'transcript'];

    /** Notes d'un emplacement, Wolof en premier. */
    public static function pour(string $placement): Collection
    {
        try {
            return self::where('placement', $placement)->get()
                ->sortBy(fn (self $note) => array_search($note->lang, array_keys(self::LANGUES)))->values();
        } catch (Throwable) {
            return new Collection; // table pas encore créée : on n'affiche rien
        }
    }

    public function url(): string
    {
        return asset('uploads/'.$this->path);
    }

    public function langLabel(): string
    {
        return self::LANGUES[$this->lang] ?? $this->lang;
    }
}
