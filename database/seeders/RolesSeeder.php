<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RolesSeeder extends Seeder
{
    protected $roles = [
        ## MANAGEMENT
        'Director',
        'Account Manager',
        'Financial Controller/Forex Manager',
        'General Manager',

        ## PURCHASE & SALE
        'Sales Manager',
        'Purchase Manager',

        ## DOCUMENTATION
        'Document Manager',
        'Operation Team',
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
