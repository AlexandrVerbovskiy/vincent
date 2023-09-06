<?php

namespace Database\Factories\LogisticQuotes;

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
            'transport_company' => $this->faker->company,
            'rate_start_date' => $this->faker->date,
            'rate_end_date' => $this->faker->date,
            'supporting_documents' => $this->faker->sentence,
        ];
    }
}
