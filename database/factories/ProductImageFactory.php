<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProductImage>
 */
class ProductImageFactory extends Factory
{
    protected $model = ProductImage::class;

    public function definition(): array
    {
        return [
            'product_id' => Product::query()->inRandomOrder()->first()->id ?? Product::factory(),
            'path' => 'https://picsum.photos/seed/' . \Illuminate\Support\Str::random(8) . '/800/600',
            'alt' => $this->faker->optional()->sentence(4),
            'position' => $this->faker->numberBetween(0, 5),
        ];
    }
}

