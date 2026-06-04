<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed default admin user
        User::factory()->create([
            'name' => 'Administrateur',
            'email' => 'admin@locationmaroc.ma',
            'password' => Hash::make('password123'),
        ]);

        // Run model seeders in dependency order
        $this->call([
            CategorieSeeder::class,
            AgenceSeeder::class,
            VehiculeSeeder::class,
            ClientSeeder::class,
            ReservationSeeder::class,
        ]);
    }
}
