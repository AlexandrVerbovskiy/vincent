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

        $bookingNumber = strtoupper($this->faker->bothify('???-######'));
        $voyageNumber = strtoupper($this->faker->bothify('???-###'));

        $bookingStatuses = [
            'Pending',
            'Confirmed - Original',
            'Confirmed - Amended',
            'Cancelled',
            'Archieved',
        ];

        return [
            'booking_number' => $bookingNumber,
            'shipping_line_quote_id' => $quote->id,
            'container_id' => $quote->container->id,
            'containers_number' => rand(15,95),
            'booking_status' => $bookingStatuses[array_rand($bookingStatuses)],
            'commodity_id' => Product::inRandomOrder()->first()->id,
            'type_of_commodity_id' => TypeOfCommodity::inRandomOrder()->first()->id,
            'origin_place_id' => Country::inRandomOrder()->first()->id,
            'port_loading_id' => $quote->loadPort->id,
            'first_discharge_port_id' => Port::inRandomOrder()->first()->id,
            'port_destination_id' => $quote->destinationPort->id,
            'empty_depot_id' => null,
            'terminal_id' => Terminal::inRandomOrder()->first()->id,
            'vessel_id' => VesselCodeLiner::inRandomOrder()->first()->id,
            'voyage_number' => $voyageNumber,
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
