<?php

namespace Database\Seeders;

use App\Models\Incoterm;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class IncotermsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $incoterms = [
            [
                'code' =>'EXW',
                'title' => 'Ex Works',
            ],
            [
                'code' =>'FCA',
                'title' => 'Free Carrier',
            ],
            [
                'code' =>'FAS',
                'title' => 'Free Alongside Ship',
            ],
            [
                'code' =>'FOB',
                'title' => 'Free Оn Board',
            ],
            [
                'code' =>'CFR',
                'title' => 'Cost and Freight',
            ],
            [
                'code' =>'CIF',
                'title' => 'Cost, Insurance and Freight',
            ],
            [
                'code' =>'CPT',
                'title' => 'Carriage Paid To',
            ],
            [
                'code' =>'CIP',
                'title' => 'Carriage and Insurance Paid to',
            ],
            [
                'code' =>'DAP',
                'title' => 'Delivered at Place',
            ],
            [
                'code' =>'DPU',
                'title' => 'Delivered at Place Unloaded',
            ],
            [
                'code' =>'DDP',
                'title' => 'Delivered Duty Paid',
            ],
        ];

        foreach ($incoterms as $incoterm){
            Incoterm::create($incoterm);
        }
    }
}
