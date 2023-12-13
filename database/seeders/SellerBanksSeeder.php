<?php

namespace Database\Seeders;

use App\Models\SellerBank;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SellerBanksSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $banks = [
            [
                'title' => 'AUSWASTE RECYCLING PTY LTD',
                'bank_name' =>'ANZ BANKING GROUP LIMITED',
                'account_number' =>'595272USD00001',
                'swift_code' =>'ANZ BAU 3M',
                'address' =>'833 COLLINS STREET, MELBOURNE VIC 3000, AUSTRALIA',
            ],
        ];

        foreach ($banks as $bank) {
            SellerBank::create($bank);
        }
    }
}
