<?php

namespace Database\Seeders;

use App\Models\Commodity;
use App\Models\Country;
use App\Models\Invoices\ProformaInvoice;
use App\Models\Parties\Party;
use App\Models\Payment;
use App\Models\Port;
use App\Models\Product;
use App\Models\ShippingCompany;
use App\Models\UnitMeasure;
use App\Models\VesselCodeLiner;
use Faker\Factory as FakerFactory;
use Illuminate\Database\Seeder;

class ProformaInvoiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = FakerFactory::create(); // Create a Faker instance

        for ($i = 1; $i <= 50; $i++) {
            ProformaInvoice::create([
                'export_beneficiary_id' => Party::inRandomOrder()->first()->id,
                'phone' => $faker->phoneNumber,
                'fax' => $faker->phoneNumber,
                'export_declaration_number' => $faker->ean13,
                'prefix_invoice_number' => 'AUS',
                'invoice_number' => str_pad(rand(1, 99999), 5, '0', STR_PAD_LEFT),
                'suffix_invoice_number' => chr(rand(65, 90)),
                'import_permit_number' => $faker->ean13,
                'invoice_issue_date' => $faker->date('Y-m-d'),
                'contract_number' => $faker->randomNumber(6, true), // Adjust number length if needed
                'agent_reference' => $faker->word,
                'ss_co_bkg' => $faker->word,

                'consignee_id' => Party::inRandomOrder()->first()->id,
                'buyer_id' => Party::inRandomOrder()->first()->id,
                'shipping_company_id' => ShippingCompany::inRandomOrder()->first()->id,

                'notify_party_id' => Party::inRandomOrder()->first()->id,
                'vessel_id' => VesselCodeLiner::inRandomOrder()->first()->id,
                'port_loading_id' => Port::inRandomOrder()->first()->id,
                'port_discharge_id' => Port::inRandomOrder()->first()->id,
                'origin_country_id' => Country::inRandomOrder()->first()->id,
                'destination_country_id' => Port::inRandomOrder()->first()->id,
                'bl_mawb_number' => $faker->ean13,
                'terms_delivery_payment' => $faker->word,

                'final_destination_id' => Port::inRandomOrder()->first()->id,
                'insured_value' => $faker->randomFloat(2, 1000, 10000),

                'shipping_mark' => $faker->word,
                'packages' => 'BALES',

                'unit_measure_id' => UnitMeasure::inRandomOrder()->first()->id,
                'commodity_id' => Product::inRandomOrder()->first()->id,
                'payment_id' => Payment::inRandomOrder()->first()->id,
                'deposit_term_id' => 1,
                'unit_price' => $faker->numberBetween(125, 750),
                'total_weight' => $faker->numberBetween(10, 100),

                'gst' => $faker->numberBetween(10, 35),

                'bank_id' => 1,
            ]);
        }
    }
}
