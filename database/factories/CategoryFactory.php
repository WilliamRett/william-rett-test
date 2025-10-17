<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class CategoryFactory extends Factory
{
    protected $model = Category::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return ['name' => $this->faker->unique()->word()];
    }
    public function smartphones(): static { return $this->state(fn() => ['name' => 'Smartphones']); }
    public function laptops(): static     { return $this->state(fn() => ['name' => 'Laptops']); }
}
