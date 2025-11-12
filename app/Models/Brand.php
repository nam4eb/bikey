<?php

namespace App\Models;

use App\Support\TextNormalizer;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Product;

class Brand extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected static function booted(): void
    {
        static::saving(function (Brand $b) {
            $b->name_ascii = TextNormalizer::ascii($b->name ?? '');
        });
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
