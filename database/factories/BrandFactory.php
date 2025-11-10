<?php

namespace Database\Factories;

use App\Models\Brand;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Brand>
 */
class BrandFactory extends Factory
{
    protected $model = Brand::class;

    public function definition(): array
    {
        $name = $this->faker->unique()->company();
        return [
            'name' => $name,
            'slug' => Str::slug($name) . '-' . Str::random(5),
            'logo_path' => null,
            'description' => $this->faker->optional()->sentence(10),
            'position' => $this->faker->numberBetween(0, 100),
            'active' => $this->faker->boolean(90),
        ];
    }
}

