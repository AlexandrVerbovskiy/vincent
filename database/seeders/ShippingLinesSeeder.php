<?php

namespace Database\Seeders;

use App\Models\LogisticQuotes\ShippingLine;
use Illuminate\Database\Seeder;

class ShippingLinesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ShippingLine::factory()->count(300)->create();
    }
}
