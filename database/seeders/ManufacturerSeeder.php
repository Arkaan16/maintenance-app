<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Manufacturer;

class ManufacturerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create default manufacturers
        Manufacturer::factory()->create(['name' => 'Dell']);
        Manufacturer::factory()->create(['name' => 'HP']);
        Manufacturer::factory()->create(['name' => 'Lenovo']);
        Manufacturer::factory()->create(['name' => 'Apple']);
        Manufacturer::factory()->create(['name' => 'Samsung']);
        Manufacturer::factory()->create(['name' => 'Canon']);
        Manufacturer::factory()->create(['name' => 'Epson']);
        Manufacturer::factory()->create(['name' => 'Cisco']);
        Manufacturer::factory()->create(['name' => 'Microsoft']);
        Manufacturer::factory()->create(['name' => 'Asus']);
        
        // Create additional random manufacturers
        Manufacturer::factory()->count(10)->create();
    }
}