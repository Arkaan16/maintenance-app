<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Location;
use App\Models\Category;
use App\Models\AssetStatus;
use App\Models\Manufacturer;
use App\Models\DeviceModel;

class SampleDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample locations if they don't exist
        $locations = ['Lantai 1', 'Lantai 2', 'Ruang Server', 'Ruang Meeting', 'Gudang'];
        foreach ($locations as $location) {
            Location::firstOrCreate(['name' => $location], ['name' => $location]);
        }

        // Create sample categories if they don't exist
        $categories = ['Laptop', 'Printer', 'Server', 'Monitor', 'Keyboard', 'Mouse'];
        foreach ($categories as $category) {
            Category::firstOrCreate(['name' => $category], ['name' => $category]);
        }

        // Create sample statuses if they don't exist
        $statuses = ['Aktif', 'Dalam Perbaikan', 'Rusak', 'Dihapus'];
        foreach ($statuses as $status) {
            AssetStatus::firstOrCreate(['name' => $status], ['name' => $status]);
        }

        // Create sample manufacturers if they don't exist
        $manufacturers = ['Lenovo', 'HP', 'Dell', 'Apple', 'Canon'];
        foreach ($manufacturers as $manufacturer) {
            Manufacturer::firstOrCreate(['name' => $manufacturer], ['name' => $manufacturer]);
        }

        // Create sample device models if they don't exist
        $models = [
            ['name' => 'ThinkPad T480', 'manufacturer_id' => 1], // Lenovo
            ['name' => 'ThinkPad X1 Carbon', 'manufacturer_id' => 1], // Lenovo
            ['name' => 'EliteBook 840 G5', 'manufacturer_id' => 2], // HP
            ['name' => 'OptiPlex 7010', 'manufacturer_id' => 3], // Dell
            ['name' => 'MacBook Pro 16-inch', 'manufacturer_id' => 4], // Apple
            ['name' => 'iMac 27-inch', 'manufacturer_id' => 4], // Apple
            ['name' => 'PIXMA G3010', 'manufacturer_id' => 5], // Canon
        ];
        
        foreach ($models as $model) {
            DeviceModel::firstOrCreate(
                ['name' => $model['name'], 'manufacturer_id' => $model['manufacturer_id']], 
                $model
            );
        }
    }
}