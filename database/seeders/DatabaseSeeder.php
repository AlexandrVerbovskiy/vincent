<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Document;
use App\Models\SaleOrder;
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

        exec('php artisan app:fill-db-countries-and-cities');

        $this->call(StreetsSeeder::class);
        $this->call(TypesSeeder::class);
        $this->call(CurrenciesSeeder::class); // need api key
        $this->call(SettingSeeder::class);

        //
        $this->call(UsersSeeder::class);

        // optional

//        $this->call(PartiesSeeder::class);
//        $this->call(PartnersSeeder::class);
//        $this->call(ProductsSeeder::class);
//        $this->call(LandTransportQuotesSeeder::class);
//        $this->call(PortsSeeder::class);
//        $this->call(ContainersSeeder::class);
//        $this->call(ShippingLinesSeeder::class);
//        $this->call(UnitMeasuresSeeder::class);
//        $this->call(IncotermsSeeder::class);
//        $this->call(PaymentsSeeder::class);
//        $this->call(PackingsSeeder::class);
//        $this->call(PaymentTermsSeeder::class);
//        $this->call(SellerBanksSeeder::class);
//        $this->call(DocumentsSeeder::class);
//        $this->call(ContractTermsSeeder::class);
//        $this->call(SaleOrdersSeeder::class);
//        $this->call(VesselCodeLinersSeeder::class);
//        $this->call(TerminalsSeeder::class);
//        $this->call(PurchaseOrdersSeeder::class);
//        $this->call(ShipmentsSeeder::class);
    }
}
