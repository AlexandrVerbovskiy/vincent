<?php

namespace Database\Seeders;

use App\Models\Currency;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CurrenciesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $currencies = config('resources.currencies');

        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('currencies')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        foreach ($currencies as $currency) {
            $data = [];
            $data['name'] = $currency['name'];
            $data['name_plural'] = $currency['name_plural'];
            $data['code'] = $currency['code'];
            $data['symbol_native'] = $currency['symbol_native'];

            Currency::create($data);
        }

        exec('php artisan app:update-currency-rate');
    }
}
