<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin user
        User::updateOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'Admin User',
                'email' => 'admin@admin.com',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // Kasir/Staff user
        User::updateOrCreate(
            ['email' => 'kasir@kasir.com'],
            [
                'name' => 'Kasir User',
                'email' => 'kasir@kasir.com',
                'password' => Hash::make('password'),
                'role' => 'kasir',
            ]
        );
    }
}

