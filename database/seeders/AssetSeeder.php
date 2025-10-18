<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Asset;
use App\Models\AssetStatus;
use App\Models\Category;
use App\Models\DeviceModel;
use App\Models\Location;
use App\Models\User;

class AssetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Check if required records exist before creating assets
        if (AssetStatus::count() === 0) {
            $this->command->info('No asset statuses found. Please run AssetStatusSeeder first.');
            return;
        }
        
        if (Category::count() === 0) {
            $this->command->info('No categories found. Please run CategorySeeder first.');
            return;
        }
        
        if (Location::count() === 0) {
            $this->command->info('No locations found. Please run LocationSeeder first.');
            return;
        }
        
        if (DeviceModel::count() === 0) {
            $this->command->info('No device models found. Please run DeviceModelSeeder first.');
            return;
        }
        
        if (User::count() === 0) {
            $this->command->info('No users found. Please run UserSeeder first.');
            return;
        }

        // Create sample assets
        Asset::factory()->count(30)->create();
    }
}