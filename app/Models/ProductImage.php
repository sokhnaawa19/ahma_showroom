<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    protected $fillable = ['product_id', 'path'];

    public function url(): string
    {
        return asset('uploads/'.$this->path);
    }
}
