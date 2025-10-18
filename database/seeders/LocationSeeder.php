<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Location;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create default locations
        Location::factory()->create(['name' => 'Office Jakarta']);
        Location::factory()->create(['name' => 'Office Surabaya']);
        Location::factory()->create(['name' => 'Warehouse Bandung']);
        Location::factory()->create(['name' => 'Headquarters']);
        Location::factory()->create(['name' => 'Branch Office Medan']);
        
        // Create additional random locations
        Location::factory()->count(10)->create();
    }
}