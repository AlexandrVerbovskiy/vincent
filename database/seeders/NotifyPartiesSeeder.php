<?php

namespace Database\Seeders;

use App\Models\Parties\Consignee;
use App\Models\Parties\NotifyParti;
use Illuminate\Database\Seeder;

class NotifyPartiesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        NotifyParti::factory()->count(500)->create();
    }
}
