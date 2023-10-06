<?php

namespace Database\Seeders;

use App\Models\PaymentTerm;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PaymentTermsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $paymentTerms = [
            [
                'name' => '30% deposit USD , balance shall pay when docs confirmed',
            ],
        ];

        foreach ($paymentTerms as $paymentTerm){
            PaymentTerm::create($paymentTerm);
        }
    }
}
