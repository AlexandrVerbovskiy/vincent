<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Street;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(RolesSeeder::class);
        $this->call(UsersSeeder::class);

        exec('php artisan app:fill-db-countries-and-cities');

        $this->call(StreetsSeeder::class);
        $this->call(PartiesSeeder::class);

        $this->call(CurrenciesSeeder::class);
        $this->call(SettingSeeder::class);
        $this->call(TypesSeeder::class);
        $this->call(PartnersSeeder::class);
        $this->call(ProductsSeeder::class);
        $this->call(LandTransportQuotesSeeder::class);
        $this->call(ShippingLinesSeeder::class);
    }
}
