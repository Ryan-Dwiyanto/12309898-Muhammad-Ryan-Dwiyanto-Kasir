<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Costumer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            ProdukSeeder::class,
        ]);

        // Create default non-member customer
        Costumer::firstOrCreate(['phone_number' => '000'], [
            'name' => 'Pelanggan Umum',
            'phone_number' => '000',
            'total_point' => 0
        ]);
    }
}

