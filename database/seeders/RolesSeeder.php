<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RolesSeeder extends Seeder
{
    protected $roles = [
        'User',
        'Admin',
        'Trader',
        'Document manager',
        'Forex manager',
        'Accounter'
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ($this->roles as $role) {
            Role::create([
                'title' => $role
            ]);
        }

    }
}
