<?php

namespace Database\Factories\LogisticQuotes;

use Database\Factories\TransportCompanyFactory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\LogisticQuotes\LandTransportQuote>
 */
class LandTransportQuoteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'quote_number' => $this->faker->unique()->numerify('####'),
            'transport_company_id' => function () {
                return TransportCompanyFactory::new()->create()->id;
            },
            'rate_start_date' => $this->faker->date,
            'rate_end_date' => $this->faker->date,
            'item_id' => function () {
                return LandTransportQuoteItemFactory::new()->create()->id;
            },
        ];
    }
}
