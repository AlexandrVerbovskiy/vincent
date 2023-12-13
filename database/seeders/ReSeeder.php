<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ReSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call(PortsSeeder::class);
        $this->call(ContainersSeeder::class);
        $this->call(StreetsSeeder::class);
        $this->call(LoadingPrefixesSeeder::class);
        $this->call(ChargeUnitsSeeder::class);

        $this->call(PartiesSeeder::class);
        $this->call(ShippingLinesSeeder::class);
        $this->call(SaleOrdersSeeder::class);
        $this->call(PurchaseOrdersSeeder::class);
        $this->call(ShipmentsSeeder::class);
    }
}
