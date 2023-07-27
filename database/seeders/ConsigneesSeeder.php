<?php

namespace Database\Seeders;

use App\Models\Parties\Consignee;
use Illuminate\Database\Seeder;

class ConsigneesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Consignee::factory()->count(500)->create();
    }
}
