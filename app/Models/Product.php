<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';

    const UPDATED_AT = null;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'image',
        'stock',
        'is_active',
        'is_trending',
        'is_best_seller',
        'is_featured'
    ];

    public function pillars()
    {
        return $this->belongsToMany(Pillar::class);
    }
}
