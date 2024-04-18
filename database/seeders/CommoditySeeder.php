<?php

namespace Database\Seeders;

use App\Models\Commodity;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CommoditySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $commodities = [
            [
                'name' => 'Crude Oil'
            ],
            [
                'name' => 'Coal'
            ],
            [
                'name' => 'Grain'
            ],
            [
                'name' => 'Containers'
            ],
            [
                'name' => 'Automobiles'
            ],
            [
                'name' => 'Steel Products'
            ],
            [
                'name' => 'Timber'
            ],
            [
                'name' => 'Chemicals'
            ],
            [
                'name' => 'Liquefied Natural Gas (LNG)'
            ],
            [
                'name' => 'Seafood'
            ]
        ];

        foreach ($commodities as $commodity) {
            Commodity::create($commodity);
        }

    }
}
