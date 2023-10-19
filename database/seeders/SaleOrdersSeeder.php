<?php

namespace Database\Seeders;

use App\Models\SaleOrder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SaleOrdersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('sale_orders')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        SaleOrder::factory()->count(100)->create();
    }
}
