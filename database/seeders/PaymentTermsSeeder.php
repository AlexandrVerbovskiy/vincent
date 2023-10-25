<?php

namespace Database\Seeders;

use App\Models\PaymentTerm;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaymentTermsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('payment_terms')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $paymentTerms = [
            [
                'name' => 'balance shall pay when docs confirmed',
            ],
            [
                'name' => 'shall be arranged after 7 days of sale contract signed',
            ],
            [
                'name' => 'balance shall be paid  within 10 days of vessel saling date',
            ],
        ];

        foreach ($paymentTerms as $paymentTerm) {
            PaymentTerm::create($paymentTerm);
        }
    }
}
