<?php

namespace Database\Factories;

use App\Models\RateInformation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\RateInformation>
 */
class RateInformationFactory extends Factory
{

    protected $model = RateInformation::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'shipping_line_code' => $this->faker->word,
            'shipping_line_name' => $this->faker->company,

            'rate_start_date' => $this->faker->date,
            'rate_end_date' => $this->faker->date,
            'quote_contract_reference' => $this->faker->text(10),
            'routing_party' => $this->faker->name,
            'origin_country' => $this->faker->country,
            'load_port_code' => $this->faker->text(5),
            'load_port_name' => $this->faker->city,
            'transshipment_port_code' => $this->faker->text(5),
            'transshipment_port_name' => $this->faker->city,
            'destination_port_code' => $this->faker->text(5),
            'destination_country' => $this->faker->country,
            'free_time_port_of_loading' => $this->faker->text(10),
            'commodity' => $this->faker->word,
            'container_size' => $this->faker->word,
            'container_type' => $this->faker->word,
            'rate_types' => $this->faker->word,
            'per_container_shipment' => $this->faker->word,
            'currency' => $this->faker->currencyCode,
            'amount' => $this->faker->randomFloat(2, 1, 1000),
        ];
    }
}
