<?php

namespace Database\Factories;

use App\Models\Country;
use App\Models\Currency;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $country = Country::has('cities')->inRandomOrder()->first();
        $currency = Currency::inRandomOrder()->first();

        return [
            'type_commodity' => $this->faker->word,
            'product_code' => $this->faker->unique()->bothify('??#####'),
            'vendor_product_code' => $this->faker->optional()->bothify('??#####'),
            'suppliers' => $this->faker->optional()->word,
            'hs_code' => $this->faker->optional()->bothify('######'),
            'weight_uom' => $this->faker->optional()->word,
            'packing_uom' => $this->faker->optional()->word,
            'product_description' => $this->faker->optional()->text,
            'vendor_product_description' => $this->faker->optional()->text,
            'prices' => $this->faker->optional()->randomFloat(2, 10, 1000),
            'unit_net_weight' => $this->faker->optional()->randomFloat(2, 0.01, 100),
            'unit_gross_weight' => $this->faker->optional()->randomFloat(2, 0.01, 100),
            'origin_country_id' => $country->id,
            'purchasing_currency_id' => $currency->id,
            'selling_currency_id' => $currency->id,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
