<?php

namespace Database\Factories;

use App\Models\Commodity;
use App\Models\Container;
use App\Models\Currency;
use App\Models\Incoterm;
use App\Models\Packing;
use App\Models\Payment;
use App\Models\PaymentTerm;
use App\Models\SellerBank;
use App\Models\UnitMeasure;
use Database\Factories\Parties\PartyFactory;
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
            'heading' => $this->faker->sentence,
            'title' => $this->faker->sentence,
            'contract_number' => $this->faker->unique()->randomNumber(6),
            'buyer_id' => function () {
                return PartyFactory::new()->create()->id;
            },
            'seller_id' => function () {
                return PartyFactory::new()->create()->id;
            },
            'commodity_id' => function () {
                return CommodityFactory::new()->create()->id;
            },
            'quantity' => $this->faker->randomFloat(2, 100, 1000),
            'quantity_tolerance' => $this->faker->randomFloat(2, 1, 10),
            'container_id' => function () {
                return ContainerFactory::new()->create()->id;
            },
            'unit_price' => $this->faker->randomFloat(2, 10, 100),
            'currency_id' => Currency::inRandomOrder()->first()->id,
            'unit_measure_id' => UnitMeasure::inRandomOrder()->first()->id,
            'total_value' => $this->faker->randomFloat(2, 1000, 10000),
            'contract_value' => $this->faker->randomFloat(2, 10000, 50000),
            'port_discharge_id' => function () {
                return PortFactory::new()->create()->id;
            },
            'port_destination_id' => function () {
                return PortFactory::new()->create()->id;
            },
            'incoterm_id' => Incoterm::inRandomOrder()->first()->id,
            'packing_id' => Packing::inRandomOrder()->first()->id,
            'payment_id' => Payment::inRandomOrder()->first()->id,
            'payment_term_id' => PaymentTerm::inRandomOrder()->first()->id,
            //        ETA
            'shipment_schedule' => '2023-12-12',
            'loading_requirement' => 15,
            'seller_bank_id' => SellerBank::inRandomOrder()->first()->id,
            'bl_instruction_id'=> null,
            'note_id' => null,
            'additional_conditions' => false,
        ];
    }
}
