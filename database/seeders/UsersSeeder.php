<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'first_name' => 'Admin',
            'last_name' => 'Admin',
            'email' => 'admin@gmail.com',
            'remember_token' => '5m7W4ljYcJ',
            'role_id' => 1,
            'password' => Hash::make('123123123'),
            'approved' => true,
            'email_verified_at' => '2023-12-12',
        ]);

        User::factory()->count(50)->create();
    }
}
