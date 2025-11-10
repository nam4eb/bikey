<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Promotion>
 */
class PromotionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->sentence(3),
            'code' => Str::upper($this->faker->unique()->word() . $this->faker->numberBetween(10, 99)),
            'type' => 'percent',
            'value' => $this->faker->randomElement([10, 15, 20, 25]),
            'active' => true,
            'description' => $this->faker->paragraph(2),
            'meta' => [
                'image' => 'https://picsum.photos/seed/' . Str::random(6) . '/800/500'
            ],
            'starts_at' => now()->subDays(rand(1, 5)),
            'ends_at' => now()->addDays(rand(5, 20)),
        ];
    }
}

