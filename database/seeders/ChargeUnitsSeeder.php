<?php

namespace Database\Seeders;

use App\Models\ChargeUnit;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChargeUnitsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('charge_units')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $chargeUnits = [
            [
                'name' => 'SUCH AS PER CONTAINER',
            ],
            [
                'name' => 'PER SHIPMENT',
            ],
        ];

        foreach ($chargeUnits as $chargeUnit){
            ChargeUnit::create($chargeUnit);
        }
    }
}
