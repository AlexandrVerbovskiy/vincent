<?php

namespace Database\Seeders;

use App\Models\LoadingPrefix;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LoadingPrefixesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('loading_prefixes')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $prefixes = [
            [
                'title' => '(empty)'
            ],
            [
                'title' => 'Avg'
            ],
            [
                'title' => 'At least'
            ],
        ];

        foreach ($prefixes as $prefix){
            LoadingPrefix::create($prefix);
        }
    }
}
