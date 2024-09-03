<?php

namespace Database\Seeders;

use App\Models\Attachment;
use App\Models\Parties\Party;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PartiesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        DB::table('parties')->truncate();
        DB::table('party_type')->truncate();
        DB::table('party_street')->truncate();

        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $buyer = [
            "code" => "228",
            "name" => "Auswaste Recycling Pty Ltd",
            "city_id" => 2328,
            "country_id" => 11,
            "post_code" => '68000',
        ];

        $buyer = Party::create($buyer);
        $buyer->streets()->detach();
        $buyer->attachStreets('Suite 1 88 McCullough Street');
        $buyer->types()->attach(1);

        Party::factory()->count(100)->create();
    }
}
