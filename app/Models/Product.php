<?php

namespace App\Models;

use App\Support\TextNormalizer;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'specs' => 'array',
    ];

    protected static function booted(): void
    {
        static::saving(function (Product $p) {
            $p->name_ascii = TextNormalizer::ascii($p->name ?? '');
            $p->short_desc_ascii = TextNormalizer::ascii($p->short_desc ?? '');
        });
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function variants()
    {
        return $this->hasMany(Variant::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }
}
