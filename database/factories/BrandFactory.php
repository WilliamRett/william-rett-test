<?php

namespace Database\Factories;

use App\Models\Brand;
use Illuminate\Database\Eloquent\Factories\Factory; 

class BrandFactory extends Factory
{
    protected $model = Brand::class;
    
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return ['name' => $this->faker->unique()->company()];
    }
    public function apple(): static   { return $this->state(fn() => ['name' => 'Apple']); }
    public function samsung(): static { return $this->state(fn() => ['name' => 'Samsung']); }
    public function dell(): static    { return $this->state(fn() => ['name' => 'Dell']); }
}
