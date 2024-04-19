<?php

namespace Database\Seeders;

use App\Models\Payment;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PaymentsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $payments = [
            [
                'name' => '30/70 TT at sight',
                'deposit' => 30,
                'balance' => 70,
                'payment_count' => 2,
                'payment_type' => 'TT',
                'payment_suffix' => 'at sight',
            ],
            [
                'name' => '20/80 TT at sight',
                'deposit' => 20,
                'balance' => 80,
                'payment_count' => 2,
                'payment_type' => 'TT',
                'payment_suffix' => 'at sight',
            ],
            [
                'name' => '10/30/70 TT at sight',
                'deposit' => 10,
                'next_payment_1' => 30,
                'balance' => 70,
                'payment_count' => 3,
                'payment_type' => 'TT',
                'payment_suffix' => 'at sight',
            ],
            [
                'name' => '25/75 TT at sight',
                'deposit' => 25,
                'balance' => 75,
                'payment_count' => 2,
                'payment_type' => 'TT',
                'payment_suffix' => 'at sight',
            ],
            [
                'name' => '15/15/70 TT at sight',
                'deposit' => 15,
                'next_payment_1' => 15,
                'balance' => 70,
                'payment_count' => 3,
                'payment_type' => 'TT',
                'payment_suffix' => 'at sight',
            ],
            [
                'name' => '50/50 TT at sight',
                'deposit' => 50,
                'balance' => 50,
                'payment_count' => 2,
                'payment_type' => 'TT',
                'payment_suffix' => 'at sight',
            ],
        ];

        foreach ($payments as $payment){
            Payment::firstOrCreate($payment);
        }
    }
}
