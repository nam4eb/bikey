<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    use HasFactory;

    protected $guarded = [];

    // Ensure frontend-friendly attribute name
    protected $appends = ['image_path'];

    public function getImagePathAttribute()
    {
        // If 'path' is already a full URL (e.g., picsum), return as is
        return $this->path;
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
