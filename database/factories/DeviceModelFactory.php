<?php

namespace Database\Factories;

use App\Models\Manufacturer;
use Illuminate\Database\Eloquent\Factories\Factory;

class DeviceModelFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->words(2, true),
            'manufacturer_id' => Manufacturer::inRandomOrder()->first()->id ?? Manufacturer::factory(),
        ];
    }
}