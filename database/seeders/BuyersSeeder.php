<?php

namespace Database\Seeders;

use App\Models\Parties\Buyer;
use Illuminate\Database\Seeder;

class BuyersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Buyer::factory()->count(500)->create();
    }
}
