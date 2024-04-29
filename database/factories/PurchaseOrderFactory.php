<?php

namespace Database\Factories;

use App\Models\Commodity;
use App\Models\Country;
use App\Models\Currency;
use App\Models\Incoterm;
use App\Models\Packing;
use App\Models\Parties\Party;
use App\Models\Payment;
use App\Models\PaymentTerm;
use App\Models\Port;
use App\Models\Product;
use App\Models\TypeOfCommodity;
use App\Models\UnitMeasure;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PurchaseOrder>
 */
class PurchaseOrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'po_number' => $this->faker->word,
            'contract_date' => $this->faker->date,
            'buyer_id' => Party::inRandomOrder()->first()->id,
            'seller_id' => Party::inRandomOrder()->first()->id,
            'commodity_id' => Product::inRandomOrder()->first()->id,
            'type_of_commodity_id' => TypeOfCommodity::inRandomOrder()->first()->id,
            'quantity' => $this->faker->numberBetween(1, 1000),
            'quantity_tolerance' => $this->faker->numberBetween(0, 10),
            'currency_id' => Currency::inRandomOrder()->first()->id,
            'origin_country_id' => Country::inRandomOrder()->first()->id,
            'unit_measure_id' => UnitMeasure::inRandomOrder()->first()->id,
            'incoterm_id' => Incoterm::inRandomOrder()->first()->id,
            'packing_id' => Packing::inRandomOrder()->first()->id,
            'payment_id' => Payment::inRandomOrder()->first()->id,
            'port_loading_id' => Port::inRandomOrder()->first()->id,
            'latest_date_shipment' => $this->faker->date,
            'loading' => $this->faker->numberBetween(1, 100),
            'note_id' => null,
        ];
    }
}
