<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\DeviceModel;
use App\Models\Location;
use App\Models\AssetStatus;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AssetFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition(): array
    {
        return [
            'asset_tag' => null, // Will be auto-generated
            'serial_number' => $this->faker->unique()->ean8,
            'purchase_date' => $this->faker->date(),
            'image_path' => null,
            'model_id' => DeviceModel::inRandomOrder()->first()->id ?? DeviceModel::factory(),
            'category_id' => Category::inRandomOrder()->first()->id ?? Category::factory(),
            'location_id' => Location::inRandomOrder()->first()->id ?? Location::factory(),
            'status_id' => AssetStatus::inRandomOrder()->first()->id ?? AssetStatus::factory(),
            'assigned_to_user_id' => User::inRandomOrder()->first()->id ?? User::factory(),
            'qr_code_path' => null, // Will be auto-generated
        ];
    }
}