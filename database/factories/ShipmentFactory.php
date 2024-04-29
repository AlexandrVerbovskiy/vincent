<?php

namespace Database\Factories;

use App\Models\Commodity;
use App\Models\Container;
use App\Models\Country;
use App\Models\Depot;
use App\Models\LogisticQuotes\ShippingLineQuote;
use App\Models\Parties\Party;
use App\Models\Port;
use App\Models\Product;
use App\Models\Terminal;
use App\Models\TypeOfCommodity;
use App\Models\VesselCodeLiner;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Shipment>
 */
class ShipmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $quote = ShippingLineQuote::inRandomOrder()->first();

        return [
            'booking_number' => $this->faker->text(10),
            'shipping_line_quote_id' => $quote->id,
            'container_id' => $quote->container->id,
            'containers_number' => $this->faker->randomNumber(),
            'booking_status' => $this->faker->text(10),
            'commodity_id' => Product::inRandomOrder()->first()->id,
            'type_of_commodity_id' => TypeOfCommodity::inRandomOrder()->first()->id,
            'origin_place_id' => Country::inRandomOrder()->first()->id,
            'port_loading_id' => $quote->loadPort->id,
            'first_discharge_port_id' => Port::inRandomOrder()->first()->id,
            'port_destination_id' => $quote->destinationPort->id,
            'empty_depot_id' => null,
            'terminal_id' => Terminal::inRandomOrder()->first()->id,
            'vessel_id' => VesselCodeLiner::inRandomOrder()->first()->id,
            'voyage_number' => $this->faker->text(10),
            'si_cutoff' => $this->faker->date,
            'vgm_cutoff' => $this->faker->date,
            'fcl_cutoff' => $this->faker->date,
            'estimated_departure_date' => $this->faker->date,
            'cargo_cutoff' => $this->faker->date,
            'shipper_id' => Party::inRandomOrder()->first()->id,
            'consignee_id' => Party::inRandomOrder()->first()->id,
            'notify_party_id' => Party::inRandomOrder()->first()->id,
        ];
    }
}
