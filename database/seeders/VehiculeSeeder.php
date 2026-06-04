<?php

namespace Database\Seeders;

use App\Models\Agence;
use App\Models\Catégorie;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;

class VehiculeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $citadine = Catégorie::where('nom', 'Citadine')->first();
        $berline = Catégorie::where('nom', 'Berline')->first();
        $suv = Catégorie::where('nom', 'SUV / 4x4')->first();
        $luxe = Catégorie::where('nom', 'Luxe & Premium')->first();

        $casablanca = Agence::where('ville', 'Casablanca')->first();
        $marrakech = Agence::where('ville', 'Marrakech')->first();
        $rabat = Agence::where('ville', 'Rabat')->first();
        $tanger = Agence::where('ville', 'Tanger')->first();

        $vehicles = [
            [
                'categorie_id' => $citadine->id,
                'agence_id' => $casablanca->id,
                'marque' => 'Dacia',
                'modele' => 'Sandero Stepway',
                'immatriculation' => '12345-A-6',
                'statut' => 'disponible',
            ],
            [
                'categorie_id' => $citadine->id,
                'agence_id' => $marrakech->id,
                'marque' => 'Hyundai',
                'modele' => 'i10',
                'immatriculation' => '67890-B-26',
                'statut' => 'disponible',
            ],
            [
                'categorie_id' => $berline->id,
                'agence_id' => $rabat->id,
                'marque' => 'Volkswagen',
                'modele' => 'Golf 8',
                'immatriculation' => '24680-D-1',
                'statut' => 'disponible',
            ],
            [
                'categorie_id' => $berline->id,
                'agence_id' => $casablanca->id,
                'marque' => 'Renault',
                'modele' => 'Clio V',
                'immatriculation' => '13579-A-6',
                'statut' => 'disponible',
            ],
            [
                'categorie_id' => $suv->id,
                'agence_id' => $tanger->id,
                'marque' => 'Jeep',
                'modele' => 'Compass',
                'immatriculation' => '11223-G-40',
                'statut' => 'disponible',
            ],
            [
                'categorie_id' => $suv->id,
                'agence_id' => $marrakech->id,
                'marque' => 'Toyota',
                'modele' => 'Rav4',
                'immatriculation' => '44556-B-26',
                'statut' => 'maintenance',
            ],
            [
                'categorie_id' => $luxe->id,
                'agence_id' => $casablanca->id,
                'marque' => 'Mercedes-Benz',
                'modele' => 'Classe C',
                'immatriculation' => '99887-A-6',
                'statut' => 'disponible',
            ],
        ];

        foreach ($vehicles as $vehicle) {
            Vehicle::create($vehicle);
        }
    }
}
