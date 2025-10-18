<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DeviceModel;

class DeviceModelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create default device models
        DeviceModel::factory()->create(['name' => 'Latitude 5420', 'manufacturer_id' => 1]); // Dell
        DeviceModel::factory()->create(['name' => 'EliteBook 840', 'manufacturer_id' => 2]); // HP
        DeviceModel::factory()->create(['name' => 'ThinkPad X1', 'manufacturer_id' => 3]); // Lenovo
        DeviceModel::factory()->create(['name' => 'MacBook Pro', 'manufacturer_id' => 4]); // Apple
        DeviceModel::factory()->create(['name' => 'Galaxy Book', 'manufacturer_id' => 5]); // Samsung
        
        // Create additional random device models
        DeviceModel::factory()->count(15)->create();
    }
}