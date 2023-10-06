<?php

namespace Database\Factories;

use App\Models\Commodity;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Commodity>
 */
class CommodityFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        do {
            $name = 'commodity_' . $this->faker->word . '_' . $this->faker->numberBetween(1, 500);
        } while (Commodity::where('name', $name)->exists());

        return [
            'name' => $name,
        ];
    }
}
