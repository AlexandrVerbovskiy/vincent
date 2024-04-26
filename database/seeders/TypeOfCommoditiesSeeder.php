<?php

namespace Database\Seeders;

use App\Models\TypeOfCommodity;
use Illuminate\Database\Seeder;

class TypeOfCommoditiesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $typeOfCommodities = [
            [
                'name' => 'Energy',
            ],
            [
                'name' => 'Precious Metal',
            ],
            [
                'name' => 'Agricultural',
            ],
            [
                'name' => 'Metals',
            ],
            [
                'name' => 'Livestock',
            ],
            [
                'name' => 'Softs',
            ],
        ];

        foreach ($typeOfCommodities as $typeOfCommodity) {
            TypeOfCommodity::create($typeOfCommodity);
        }
    }
}
