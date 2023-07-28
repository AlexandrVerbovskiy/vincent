<?php

namespace Database\Seeders;

use App\Models\Type;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TypesSeeder extends Seeder
{
    protected $types = [
        'buyer',
        'consignee',
        'notify party',
        'exporter',
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ($this->types as $type) {
            Type::create([
                'title' => $type
            ]);
        }

    }
}
