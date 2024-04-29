<?php

namespace Database\Factories;

use App\Models\BillOfLadingInstruction;
use App\Models\Commodity;
use App\Models\Container;
use App\Models\Currency;
use App\Models\Incoterm;
use App\Models\Packing;
use App\Models\Parties\Party;
use App\Models\Payment;
use App\Models\Port;
use App\Models\Bank;
use App\Models\Product;
use App\Models\TypeOfCommodity;
use App\Models\UnitMeasure;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SaleOrder>
 */
class SaleOrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence,
            'contract_number' => $this->faker->unique()->randomNumber(6),
            'buyer_id' => Party::inRandomOrder()->first()->id,
            'seller_id' => Party::inRandomOrder()->first()->id,
            'commodity_id' => Product::inRandomOrder()->first()->id,
            'type_of_commodity_id' => TypeOfCommodity::inRandomOrder()->first()->id,
            'quantity' => $this->faker->randomFloat(2, 100, 1000),
            'quantity_tolerance' => $this->faker->randomFloat(2, 1, 10),
            'container_id' => Container::inRandomOrder()->first()->id,
            'unit_price' => $this->faker->randomFloat(2, 10, 100),
            'currency_id' => Currency::inRandomOrder()->first()->id,
            'unit_measure_id' => UnitMeasure::inRandomOrder()->first()->id,
            'contract_value' => $this->faker->randomFloat(2, 10000, 50000),
            'port_destination_id' => Port::inRandomOrder()->first()->id,
            'port_loading_id' => Port::inRandomOrder()->first()->id,
            'incoterm_id' => Incoterm::inRandomOrder()->first()->id,
            'packing_id' => Packing::inRandomOrder()->first()->id,
            'payment_id' => Payment::inRandomOrder()->first()->id,

            // other_terms
            // payment terms
            // ETA
            // documents

            'shipment_schedule' => '2023-12-12',
            'loading_requirement' => 15,
            'seller_bank_id' => Bank::inRandomOrder()->first()->id,
            'bl_instruction_id'=> BillOfLadingInstruction::inRandomOrder()->first()->id,
            'note_id' => null,
            'additional_conditions' => false,
        ];
    }
}
