<?php

namespace App\Console\Commands;

use App\Models\City;
use App\Models\Country;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class FillDBCountriesAndCities extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:fill-db-countries-and-cities';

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
        $response = Http::get('https://countriesnow.space/api/v0.1/countries');

        $countries = $response->json();

        foreach ($countries['data'] as $item){
            $country = Country::create([
                'code' => $item['iso2'],
                'name' => $item['country'],
            ]);

            foreach ($item['cities'] as $city){
                City::create([
                    'country_id' => $country->id,
                    'name' => $city
                ]);
            }
        }
    }
}
