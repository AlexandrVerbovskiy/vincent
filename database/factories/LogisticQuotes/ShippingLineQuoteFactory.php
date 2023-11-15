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
            'shipping_company_id' => ShippingCompany::inRandomOrder()->first()->id,
            'rate_start_date' => $this->faker->date,
            'rate_end_date' => $this->faker->date,
            'quote_contract_reference' => $this->faker->text(10),
            'routing_party' => $this->faker->name,
            'origin_country' => $this->faker->country,
            'load_port_code' => $loadPort->un_code,
            'load_port_name' => $loadPort->name,
            'transshipment_port_code' => $transshipmentPort->un_code,
            'transshipment_port_name' => $transshipmentPort->name,
            'destination_port_code' => $destinationPort->un_code,
            'destination_port_name' => $destinationPort->name,
            'destination_country' => $this->faker->country,
            'free_time_port_of_loading' => $this->faker->text(10),
            'commodity' => $this->faker->text(6),
            'container_size' => $this->faker->word,
            'container_type' => Container::inRandomOrder()->first()->name,
            'rate_types' => $this->faker->word,
            'per_container_shipment' => $this->faker->word,
            'currency_id' => Currency::inRandomOrder()->first()->id,
            'amount' => $this->faker->randomFloat(2, 1, 1000),
        ];
    }
}
