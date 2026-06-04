<?php

namespace Database\Seeders;

use App\Models\Agence;
use Illuminate\Database\Seeder;

class AgenceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $agences = [
            [
                'nom' => 'Agence Casablanca Maârif',
                'adresse' => 'Boulevard Zerktouni, Maârif',
                'ville' => 'Casablanca',
                'telephone' => '0522457890',
            ],
            [
                'nom' => 'Agence Marrakech Guéliz',
                'adresse' => 'Avenue Mohammed V, Guéliz',
                'ville' => 'Marrakech',
                'telephone' => '0524331245',
            ],
            [
                'nom' => 'Agence Rabat Agdal',
                'adresse' => 'Avenue de France, Agdal',
                'ville' => 'Rabat',
                'telephone' => '0537778901',
            ],
            [
                'nom' => 'Agence Tanger Ville',
                'adresse' => 'Avenue d\'Espagne, Centre Ville',
                'ville' => 'Tanger',
                'telephone' => '0539943210',
            ],
        ];

        foreach ($agences as $agence) {
            Agence::create($agence);
        }
    }
}
