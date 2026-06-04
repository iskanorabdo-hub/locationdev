<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $clients = [
            [
                'nom' => 'El Mansouri',
                'prenom' => 'Youssef',
                'email' => 'youssef.mansouri@example.ma',
                'telephone' => '0661234567',
                'permis_conduire' => 'AB123456',
            ],
            [
                'nom' => 'Berrada',
                'prenom' => 'Amina',
                'email' => 'amina.berrada@example.ma',
                'telephone' => '0670987654',
                'permis_conduire' => 'CD789012',
            ],
            [
                'nom' => 'Alami',
                'prenom' => 'Tarik',
                'email' => 'tarik.alami@example.ma',
                'telephone' => '0655443322',
                'permis_conduire' => 'EF345678',
            ],
        ];

        foreach ($clients as $client) {
            Client::create($client);
        }
    }
}
