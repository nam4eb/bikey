<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    protected $model = Category::class;

    public function definition(): array
    {
        $name = $this->faker->unique()->words(2, true);
        return [
            'parent_id' => null,
            'name' => Str::title($name),
            'slug' => Str::slug($name) . '-' . Str::random(5),
            'description' => $this->faker->optional()->sentence(12),
            'position' => $this->faker->numberBetween(0, 100),
            'active' => $this->faker->boolean(95),
        ];
    }

    public function child(Category $parent): self
    {
        return $this->state(fn () => [
            'parent_id' => $parent->id,
        ]);
    }
}

