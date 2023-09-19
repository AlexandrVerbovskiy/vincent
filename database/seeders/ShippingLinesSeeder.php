<?php

namespace Database\Seeders;

use App\Models\LogisticQuotes\ShippingLineQuote;
use Illuminate\Database\Seeder;

class ShippingLinesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ShippingLineQuote::factory()->count(100)->create();
    }
}
