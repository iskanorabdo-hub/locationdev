<?php

namespace Database\Seeders;

use App\Models\Catégorie;
use Illuminate\Database\Seeder;

class CategorieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'nom' => 'Citadine',
                'description' => 'Voitures compactes idéales pour circuler en ville et effectuer de courts trajets au Maroc.',
                'prix_journalier' => 200.00, // MAD par jour
            ],
            [
                'nom' => 'Berline',
                'description' => 'Voitures confortables adaptées aux longs trajets sur autoroute au Maroc.',
                'prix_journalier' => 350.00,
            ],
            [
                'nom' => 'SUV / 4x4',
                'description' => 'Véhicules robustes pour les routes de montagne, le désert et les pistes marocaines.',
                'prix_journalier' => 500.00,
            ],
            [
                'nom' => 'Luxe & Premium',
                'description' => 'Véhicules haut de gamme pour voyages d\'affaires ou événements prestigieux au Maroc.',
                'prix_journalier' => 900.00,
            ],
        ];

        foreach ($categories as $category) {
            Catégorie::create($category);
        }
    }
}
