<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seller extends Model
{
    protected $fillable = ['code', 'name', 'role', 'active'];

    protected function casts(): array
    {
        return ['active' => 'boolean'];
    }
}
