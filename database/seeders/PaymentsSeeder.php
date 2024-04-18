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
                'name' => '30/70 TT at sight'
            ],
            [
                'name' => '20/80 TT at sight'
            ],
            [
                'name' => '10/30/70 TT at sight'
            ],
            [
                'name' => '25/75 TT at sight'
            ],
            [
                'name' => '15/15/70 TT at sight'
            ],
            [
                'name' => '50/50 TT at sight'
            ],
        ];

        foreach ($payments as $payment){
            Payment::firstOrCreate($payment);
        }
    }
}
