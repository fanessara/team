<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'image',
        'is_active',
    ];

    public function products(): HasMany
    {
        // Pastikan nanti model Product sudah ada
        return $this->hasMany(Product::class);
    }
}
