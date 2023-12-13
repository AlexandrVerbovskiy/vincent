<?php

namespace Database\Seeders;

use App\Models\LogisticQuotes\ShippingLineQuote;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ShippingLinesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('shipping_line_quotes')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        ShippingLineQuote::factory()->count(100)->create();
    }
}
