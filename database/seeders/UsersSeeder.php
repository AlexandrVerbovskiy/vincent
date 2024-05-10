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
        $admins = [
            [
                'first_name' => 'Admin',
                'last_name' => 'Admin',
                'role_id' => 1,
                'email' => config('user.test_user_email'),
                'password' => Hash::make(config('user.test_user_password')),
                'email_verified_at' => '2023-12-12',
                'approved' => true,
            ],
            [
                'first_name' => 'Admin',
                'last_name' => 'YDK',
                'role_id' => 1,
                'email' => config('user.user_email'),
                'password' => Hash::make(config('user.user_password')),
                'email_verified_at' => '2023-12-12',
                'approved' => true,
            ]
        ];

        foreach ($admins as $admin) {
            User::firstOrCreate([
                'email' => $admin['email'],
            ], $admin);
        }

        User::factory()->count(50)->create();
    }
}
