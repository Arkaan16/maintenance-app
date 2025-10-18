<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AssetStatus;

class AssetStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create default asset statuses
        AssetStatus::factory()->create(['name' => 'Available']);
        AssetStatus::factory()->create(['name' => 'In Use']);
        AssetStatus::factory()->create(['name' => 'Maintenance']);
        AssetStatus::factory()->create(['name' => 'Repair']);
        AssetStatus::factory()->create(['name' => 'Retired']);
        AssetStatus::factory()->create(['name' => 'Lost']);
        AssetStatus::factory()->create(['name' => 'Stolen']);
    }
}