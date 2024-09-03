<?php

namespace Database\Factories;

use App\Models\Country;
use App\Models\Currency;
use App\Models\Parties\Partner;
use App\Models\Product;
use App\Models\TypeOfCommodity;
use App\Models\UnitMeasure;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Product::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $country = Country::has('cities')->inRandomOrder()->first();
        $currency = Currency::inRandomOrder()->first();

        $commoditiesByType = [
            "Energy" => ["Crude oil", "Natural gas"],
            "Precious Metal" => ["Gold", "Silver", "Platinum", "Palladium"],
            "Agricultural" => ["Wheat", "Corn", "Coffee", "Cotton", "Sugar", "Soybeans", "Rice", "Cocoa"],
            "Metals" => ["Aluminum", "Copper", "Iron ore", "Nickel", "Zinc", "Lead"],
            "Livestock" => ["Cattle", "Pigs", "Chicken", "Sheep", "Goats"],
            "Softs" => ["Cotton", "Cocoa", "Coffee", "Sugar", "Orange Juice"]
        ];

        // get random element
        $commodityType = $this->faker->randomElement(array_keys($commoditiesByType));
        $commodity = $this->faker->randomElement($commoditiesByType[$commodityType]);

        return [
            'name' => $commodity,
            'type_commodity_id' => TypeOfCommodity::where('name', $commodityType)->inRandomOrder()->first()->id,
            'product_code' => strtoupper($this->faker->lexify('???') . $this->faker->numberBetween(1000, 9999)),
            'vendor_product_code' => strtoupper($this->faker->lexify('???') . $this->faker->numberBetween(1000, 9999)),
            'supplier_id' => Partner::inRandomOrder()->whereHas('supplier')->first()->id,
            'hs_code' => $this->faker->optional()->bothify('######'),
            'weight_uom' => $this->faker->optional()->randomFloat(2, 30, 200),
            'unit_measure_id' => UnitMeasure::inRandomOrder()->first()->id,
            'packing_uom' => $this->getPacking($commodityType),
            'product_description' => $this->faker->optional()->text,
            'vendor_product_description' => $this->faker->optional()->text,
            'price' => $this->faker->optional()->randomFloat(2, 100, 1000),
            'unit_net_weight' => $this->faker->optional()->randomFloat(2, 15, 200),
            'unit_gross_weight' => $this->faker->optional()->randomFloat(2, 15, 200),
            'origin_country_id' => $country->id,
            'purchasing_currency_id' => $currency->id,
            'selling_currency_id' => $currency->id,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    private function getPacking($productCategory)
    {
        switch ($productCategory) {
            case "Energy":
                return $this->faker->randomElement(['barrel', 'cubic meter']);
            case "Precious Metal":
                return $this->faker->randomElement(['ounce', 'gram']);
            case "Agricultural":
                return $this->faker->randomElement(['ton', 'bushel']);
            case "Metals":
                return $this->faker->randomElement(['ton', 'pound']);
            case "Livestock":
                return $this->faker->randomElement(['head', 'pound']);
            case "Softs":
                return $this->faker->randomElement(['bale', 'bag']);
            default:
                return null;
        }
    }
}
