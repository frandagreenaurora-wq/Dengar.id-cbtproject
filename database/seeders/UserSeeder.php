<?php

namespace Database\Seeders;

use App\Models\Counselor;
use App\Models\Role;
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
        $userRole = Role::firstOrCreate(['name' => 'user']);
        $counselorRole = Role::firstOrCreate(['name' => 'counselor']);
        $adminRole = Role::firstOrCreate(['name' => 'admin']);

        // Test User
        User::firstOrCreate(
            ['email' => 'frandagreen@gmail.com'],
            [
                'role_id' => $userRole->id,
                'name' => 'Regular User',
                'username' => 'user',
                'password' => 'frandagreen',
            ]
        );

        // Test Counselor
        $counselor = User::firstOrCreate(
            ['email' => 'counselor@dengar.id'],
            [
                'role_id' => $counselorRole->id,
                'name' => 'School Counselor',
                'username' => 'counselor',
                'password' => Hash::make('password'),
            ]
        );

        Counselor::firstOrCreate(['user_id' => $counselor->id]);

        // Test Admin
        User::firstOrCreate(
            ['email' => 'admin@dengar.id'],
            [
                'role_id' => $adminRole->id,
                'name' => 'Administrator',
                'username' => 'admin',
                'password' => Hash::make('password'),
            ]
        );
    }
}
