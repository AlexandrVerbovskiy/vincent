<?php

namespace Database\Seeders;

use App\Models\Parties\Exporter;
use Illuminate\Database\Seeder;

class ExportersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Exporter::factory()->count(700)->create();
    }
}
