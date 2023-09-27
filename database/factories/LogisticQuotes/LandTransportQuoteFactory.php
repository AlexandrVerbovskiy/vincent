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
            'transport_company_id' => function () {
                return TransportCompanyFactory::new()->create()->id;
            },
            'rate_start_date' => $this->faker->date,
            'rate_end_date' => $this->faker->date,
            'site' => $this->faker->word,
            'suburb' => $this->faker->word,
            'equipment' => $this->faker->word,
            'transport_rate' => $this->faker->randomFloat(2, 0, 1000),
            'wharf_fee' => $this->faker->randomFloat(2, 0, 1000),
            'fuel_surcharge' => $this->faker->randomFloat(2, 0, 1000),
            'energy_surcharge' => $this->faker->randomFloat(2, 0, 1000),
            'booking_fee' => $this->faker->randomFloat(2, 0, 1000),
            'container_chain_fee' => $this->faker->randomFloat(2, 0, 1000),
            'other_fee' => $this->faker->randomFloat(2, 0, 1000),
            'total_rate_before_au_gst' => $this->faker->randomFloat(2, 0, 1000),
            'total_rate_after_au_gst' => $this->faker->randomFloat(2, 0, 1000),
        ];
    }
}
