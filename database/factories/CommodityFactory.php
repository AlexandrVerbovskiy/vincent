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
        $name = $this->faker->unique()->word;

        // Проверяем, существует ли такое имя в таблице 'commodities'
        if (Commodity::where('name', $name)->exists()) {
            // Если имя уже существует, генерируем новое уникальное имя
            $name = $this->faker->unique()->word;
        }

        return [
            'name' => $name,
        ];
    }
}
