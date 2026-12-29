<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SavedCart extends Model
{
    protected $fillable = ['user_id', 'items', 'reminded_at'];

    protected function casts(): array
    {
        return ['items' => 'array', 'reminded_at' => 'datetime'];
    }

    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
