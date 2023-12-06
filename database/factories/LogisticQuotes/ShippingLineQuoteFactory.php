<?php

namespace Database\Factories\LogisticQuotes;

use App\Models\Container;
use App\Models\Currency;
use App\Models\Port;
use App\Models\RateInformation;
use App\Models\ShippingCompany;
use Database\Factories\CommodityFactory;
use Database\Factories\RateInformationFactory;
use Database\Factories\ShippingCompanyFactory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\LogisticQuotes\ShippingLineQuote>
 */
class ShippingLineQuoteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $loadPort = Port::inRandomOrder()->first();
        $destinationPort = Port::inRandomOrder()->first();
        $transshipmentPort = Port::inRandomOrder()->first();

        return [
            'shipping_company_id' => ShippingCompany::factory()->create()->id,
            'rate_start_date' => $this->faker->date,
            'rate_end_date' => $this->faker->date,
            'quote_contract_reference' => $this->faker->text(10),
            'routing_party' => $this->faker->name,
            'origin_country' => $this->faker->country,

            'load_port_id' => $loadPort->id,
            'transshipment_port_id' => $transshipmentPort->id,
            'destination_port_id' => $destinationPort->id,

            'destination_country' => $this->faker->country,
            'free_time_port_of_loading' => $this->faker->text(10),
            'commodity' => $this->faker->text(6),
            'container_size' => $this->faker->word,
            'container_type' => Container::inRandomOrder()->first()->name,
            'rate_types' => $this->faker->word,
            'currency_id' => Currency::inRandomOrder()->first()->id,
        ];
    }
}
