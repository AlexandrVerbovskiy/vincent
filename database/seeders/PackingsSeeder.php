<?php

namespace Database\Seeders;

use App\Models\Packing;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PackingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $packings = [
            [
                'name' => 'Standard export packing shipped in bales in containers'
            ],
        ];

        foreach ($packings as $packing){
            Packing::create($packing);
        }
    }
}
