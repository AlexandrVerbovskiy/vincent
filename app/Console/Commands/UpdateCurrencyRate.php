<?php

namespace App\Console\Commands;

use App\Models\Currency;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class UpdateCurrencyRate extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:update-currency-rate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $url = "https://api.fastforex.io/fetch-all?api_key=" . config('currency.api_key');

        $response = Http::get($url);

        $data = json_decode($response->body(), true);

        foreach ($data['results'] as $key => $value) {
            $currency = Currency::where('code', $key)->first();

            if ($currency) {
                $currency->rate = $value;
                $currency->save();
            }
        }
    }
}
