<?php

namespace Database\Seeders;

use App\Models\Invoices\ProformaInvoice;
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
                'export_beneficiary_id' => $faker->numberBetween(1, 100),
                'phone' => $faker->phoneNumber,
                'fax' => $faker->phoneNumber,
                'export_declaration_number' => $faker->ean13,
                'invoice_number' => $this->generateInvoiceNumber(),
                'import_permit_number' => $faker->ean13,
                'invoice_issue_date' => $faker->date('Y-m-d'),
                'contract_number' => $faker->randomNumber(6, true), // Adjust number length if needed
                'agent_reference' => $faker->word,
                'ss_co_bkg' => $faker->word,

                'consignee_id' => $faker->numberBetween(1, 100),
                'buyer_id' => $faker->numberBetween(1, 100),
                'shipping_company_id' => $faker->numberBetween(1, 100),

                'notify_party_id' => $faker->numberBetween(1, 100),
                'vessel_id' => $faker->numberBetween(1, 1000),
                'port_loading_id' => $faker->numberBetween(1, 30),
                'port_discharge_id' => $faker->numberBetween(1, 30),
                'origin_country_id' => $faker->numberBetween(1, 220),
                'destination_country_id' => $faker->numberBetween(1, 220),
                'bl_mawb_number' => $faker->ean13,
                'terms_delivery_payment' => $faker->word,

                'final_destination_id' => $faker->numberBetween(1, 30),
                'insured_value' => $faker->randomFloat(2, 1000, 10000),

                'shipping_mark' => $faker->word,
                'packages' => 'BALES',

                'unit_measure_id' => $faker->numberBetween(1, 4),
                'commodity_id' => $faker->numberBetween(3, 6),
                'payment_id' => $faker->numberBetween(1, 5),
                'deposit_term_id' => 1,
                'unit_price' => $faker->numberBetween(125, 750),
                'total_weight' => $faker->numberBetween(10, 100),

                'gst' => $faker->numberBetween(10, 35),

                'bank_id' => 1,
            ]);
        }
    }

    /**
     * Generate a random invoice number.
     *
     * @return string
     */
    private function generateInvoiceNumber(): string
    {
        // Generate a random invoice number (e.g., prefix + random digits)
        $prefix = 'AUS';
        $suffix =  chr(rand(65, 90));
        $randomDigits = str_pad(rand(1, 99999), 5, '0', STR_PAD_LEFT); // Generate 5-digit random number
        return $prefix . $randomDigits . $suffix;
    }
}
