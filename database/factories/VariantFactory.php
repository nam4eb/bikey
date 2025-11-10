<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\Variant;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Variant>
 */
class VariantFactory extends Factory
{
    protected $model = Variant::class;

    public function definition(): array
    {
        return [
            'product_id' => Product::inRandomOrder()->value('id') ?? Product::factory(),
            'sku' => strtoupper(Str::random(3)) . '-' . $this->faker->unique()->numerify('######'),
            'color' => $this->faker->optional()->safeColorName(),
            'version' => $this->faker->optional()->randomElement(['Standard', 'Pro', 'Ultra']),
            'price_override' => $this->faker->optional(0.4)->randomFloat(2, 10, 5000),
            'stock' => $this->faker->numberBetween(0, 100),
        ];
    }
}

