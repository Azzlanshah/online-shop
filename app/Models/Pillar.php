<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Pillar extends Model
{
    use HasFactory;

    protected $keyType = 'string';
    public $incrementing = false;

    // protected $fillable = [
    //     'name',
    //     'slug',
    //     'color'
    // ];

    protected $guarded = 'id';

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($pillar) {
            if (empty($pillar->id)) {
                $pillar->id = (string) Str::uuid();
            }
        });
    }

    public function products()
    {
        return $this->belongsToMany(Product::class);
    }
}
