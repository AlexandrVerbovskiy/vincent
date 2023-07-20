<?php

namespace Database\Seeders;

use App\Models\Parties\Party;
use Illuminate\Database\Seeder;

class PartySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Party::factory(50)->create();
    }
}
