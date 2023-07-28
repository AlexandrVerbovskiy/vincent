<?php

namespace Database\Seeders;

use App\Models\Parties\Party;
use Illuminate\Database\Seeder;

class PartiesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Party::factory()->count(700)->create();
    }
}
