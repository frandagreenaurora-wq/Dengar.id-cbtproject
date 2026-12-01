<?php

namespace Database\Seeders;

use App\Models\Counselor;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Test User
        User::updateOrCreate(
            ['email' => 'frandagreen@gmail.com'],
            [
                'username' => 'user',
                'password' => 'frandagreen',
                'id_role' => 3,
            ]
        );

        // Test Counselor
        $counselor = User::updateOrCreate(
            ['email' => 'counselor@dengar.id'],
            [
                'username' => 'counselor',
                'password' => 'konselor',
                'id_role' => 2,
            ]
        );

        Counselor::firstOrCreate(['user_id' => $counselor->id]);

        // Test Admin
        User::updateOrCreate(
            ['email' => 'admin@dengar.id'],
            [
                'username' => 'admin',
                'password' => Hash::make('admin'),
                'id_role' => 1,
            ]
        );
    }
}
