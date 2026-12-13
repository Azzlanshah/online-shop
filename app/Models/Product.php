<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $keyType = 'string';
    public $incrementing = false;

    const UPDATED_AT = null;

    // protected $fillable = [
    //     'name',
    //     'slug',
    //     'description',
    //     'price',
    //     'image',
    //     'stock',
    //     'is_active',
    //     'is_trending',
    //     'is_best_seller',
    //     'is_featured'
    // ];

    protected $guarded = 'id';

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($product) {
            if (empty($product->id)) {
                $product->id = (string) Str::uuid();
            }
        });
    }

    public function pillars()
    {
        return $this->belongsToMany(Pillar::class);
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }
}
