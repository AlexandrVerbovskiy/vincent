<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(RolesSeeder::class);

        $this->call(CountriesSeeder::class);
        $this->call(StreetsSeeder::class);
        $this->call(TypesSeeder::class);
        $this->call(CurrenciesSeeder::class); // need api key (fastforex.io)
        $this->call(SettingSeeder::class);
        $this->call(CertificateTypesSeeder::class);

        //
        $this->call(UsersSeeder::class);

        // fake data
//        $this->call(TypeOfCommoditiesSeeder::class);
//        $this->call(PartiesSeeder::class);
//        $this->call(BlInsturctionsSeeder::class);
//        $this->call(PartnersSeeder::class);
//        $this->call(UnitMeasuresSeeder::class);
//
//        $this->call(ProductsSeeder::class);
//        $this->call(LandTransportQuotesSeeder::class);
//        $this->call(PortsSeeder::class);
//        $this->call(ContainersSeeder::class);
//        $this->call(ShippingLinesSeeder::class);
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
//        $this->call(ProformaInvoiceSeeder::class);
//        $this->call(CommercialInvoiceSeeder::class);
    }
}
