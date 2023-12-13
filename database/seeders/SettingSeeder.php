<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('settings')->delete();

        $configs = [
            'TOTAL_RATE_COEFFICIENT' => 1.1,
        ];

        foreach ($configs as $key => $value) {
            DB::table('settings')->insert([
                'key' => $key,
                'value' => $value,
            ]);
        }
    }
}
