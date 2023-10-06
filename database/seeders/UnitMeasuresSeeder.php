<?php

namespace Database\Seeders;

use App\Models\UnitMeasure;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UnitMeasuresSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $measures = [
            [
                'name' => 'MT',
                'value_kg' => 1000,
            ],
            [
                'name' => 'KG',
                'value_kg' => 1,
            ],
            [
                'name' => 'LB',
                'value_kg' => 0.45359,
            ],
            [
                'name' => 'G',
                'value_kg' => 0.001,
            ],
        ];

        foreach ($measures as $measure){
            UnitMeasure::create($measure);
        }
    }
}
