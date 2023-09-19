<?php

namespace Database\Seeders;

use App\Models\LogisticQuotes\LandTransportQuote;
use Illuminate\Database\Seeder;

class LandTransportQuotesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        LandTransportQuote::factory()->count(500)->create();
    }
}
