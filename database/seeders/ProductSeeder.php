<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    { 
        $apple       = Brand::firstWhere('name', 'Apple');
        $samsung     = Brand::firstWhere('name', 'Samsung');
        $dell        = Brand::firstWhere('name', 'Dell');
        $smartphones = Category::firstWhere('name', 'Smartphones');
        $laptops     = Category::firstWhere('name', 'Laptops');
 
        Product::factory()->for($apple)->for($smartphones)->create(['name' => 'iPhone 14']);
        Product::factory()->for($apple)->for($smartphones)->create(['name' => 'iPhone 13']);
        Product::factory()->for($samsung)->for($smartphones)->create(['name' => 'Galaxy S24']);
        Product::factory()->for($dell)->for($laptops)->create(['name' => 'XPS 13']);
 
        Product::factory(20)
            ->recycle([$apple, $samsung, $dell])
            ->recycle([$smartphones, $laptops])
            ->create();
    }
}
