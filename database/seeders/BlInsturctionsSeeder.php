<?php

namespace Database\Seeders;

use App\Models\BillOfLadingInstruction;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BlInsturctionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 0; $i < 50; $i++) {
            BillOfLadingInstruction::create([
                'hs_code' => fake()->numerify('######'),
                'description' => fake()->sentence(5),
                'shipper_id' => rand(1, 100),
                'consignee_id' => rand(1, 100),
                'notify_party_id' => rand(1, 100),
            ]);
        }
    }
}
