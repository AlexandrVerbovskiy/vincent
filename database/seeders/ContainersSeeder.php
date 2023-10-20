<?php

namespace Database\Seeders;

use App\Models\Container;
use App\Models\PurchaseOrder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ContainersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('containers')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $containers = [
            [
                'name' => "45GP/High Cube GP (40'x8'x9'6)",
                'description' =>'High Cube General Purpose',
            ],
        ];

        foreach ($containers as $container) {
            Container::create($container);
        }
    }
}
