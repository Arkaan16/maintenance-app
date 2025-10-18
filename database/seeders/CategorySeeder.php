<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create default categories
        Category::factory()->create(['name' => 'Laptop']);
        Category::factory()->create(['name' => 'Desktop']);
        Category::factory()->create(['name' => 'Monitor']);
        Category::factory()->create(['name' => 'Printer']);
        Category::factory()->create(['name' => 'Scanner']);
        Category::factory()->create(['name' => 'Projector']);
        Category::factory()->create(['name' => 'Server']);
        Category::factory()->create(['name' => 'Network Equipment']);
        Category::factory()->create(['name' => 'Mobile Device']);
        Category::factory()->create(['name' => 'Tablet']);
        
        // Create additional random categories
        Category::factory()->count(5)->create();
    }
}