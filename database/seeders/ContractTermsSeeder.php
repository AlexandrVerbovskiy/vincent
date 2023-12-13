<?php

namespace Database\Seeders;

use App\Models\ContractTerm;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ContractTermsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $contractTerms = [
            [
                'title' => null,
                'term' => '
                Contract term is CNF. Buyer will take fully responsibilities for the cargo after vessel
                arrive to Port of destination, buyer must pay for any extra charges when any custom clear and import
                permit issue happen'
                ,
            ],
            [
                'title' => '',
                'term' => 'This contract shall also be deemed as binding between Buyer and Seller should
AUSWASTE RECYCLING PTY. LTD. not receive a signed contract within 3 days of issued date',
            ],
        ];

        foreach ($contractTerms as $contractTerm) {
            ContractTerm::create($contractTerm);
        }
    }
}
