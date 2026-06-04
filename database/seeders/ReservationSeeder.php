<?php

namespace Database\Seeders;

use App\Models\Agence;
use App\Models\Client;
use App\Models\Paiement;
use App\Models\Reservation;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class ReservationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $youssef = Client::where('email', 'youssef.mansouri@example.ma')->first();
        $amina = Client::where('email', 'amina.berrada@example.ma')->first();
        $tarik = Client::where('email', 'tarik.alami@example.ma')->first();

        $sandero = Vehicle::where('immatriculation', '12345-A-6')->first();  // Citadine Casablanca
        $golf = Vehicle::where('immatriculation', '24680-D-1')->first();     // Berline Rabat
        $jeep = Vehicle::where('immatriculation', '11223-G-40')->first();    // SUV Tanger
        $mercedes = Vehicle::where('immatriculation', '99887-A-6')->first(); // Luxe Casablanca

        $casablanca = Agence::where('ville', 'Casablanca')->first();
        $rabat = Agence::where('ville', 'Rabat')->first();
        $marrakech = Agence::where('ville', 'Marrakech')->first();
        $tanger = Agence::where('ville', 'Tanger')->first();

        // Réservation 1 : Youssef loue la Dacia Sandero (confirmée + payée) → statut LOUE
        $res1 = Reservation::create([
            'client_id' => $youssef->id,
            'vehicle_id' => $sandero->id,
            'agence_depart_id' => $casablanca->id,
            'agence_retour_id' => $casablanca->id,
            'date_debut' => Carbon::today(),
            'date_fin' => Carbon::today()->addDays(4),
            'statut' => 'confirmee',
            'prix_total' => 5 * $sandero->categorie->prix_journalier, // 5 jours × 200 DH
        ]);
        Paiement::create([
            'reservation_id' => $res1->id,
            'montant' => $res1->prix_total,
            'date_paiement' => Carbon::now(),
            'methode_paiement' => 'carte',
            'statut' => 'paye',
        ]);
        $sandero->update(['statut' => 'loue']);

        // Réservation 2 : Amina loue la VW Golf (confirmée + payée) → statut LOUE
        $res2 = Reservation::create([
            'client_id' => $amina->id,
            'vehicle_id' => $golf->id,
            'agence_depart_id' => $rabat->id,
            'agence_retour_id' => $marrakech->id,
            'date_debut' => Carbon::today()->subDays(1),
            'date_fin' => Carbon::today()->addDays(2),
            'statut' => 'confirmee',
            'prix_total' => 4 * $golf->categorie->prix_journalier, // 4 jours × 350 DH
        ]);
        Paiement::create([
            'reservation_id' => $res2->id,
            'montant' => $res2->prix_total,
            'date_paiement' => Carbon::now()->subDay(),
            'methode_paiement' => 'especes',
            'statut' => 'paye',
        ]);
        $golf->update(['statut' => 'loue']);

        // Réservation 3 : Tarik réserve le Jeep Compass (en attente de paiement)
        Reservation::create([
            'client_id' => $tarik->id,
            'vehicle_id' => $jeep->id,
            'agence_depart_id' => $tanger->id,
            'agence_retour_id' => $tanger->id,
            'date_debut' => Carbon::today()->addDays(3),
            'date_fin' => Carbon::today()->addDays(8),
            'statut' => 'en_attente',
            'prix_total' => 6 * $jeep->categorie->prix_journalier, // 6 jours × 500 DH
        ]);

        // Réservation 4 : Youssef réserve la Mercedes (terminée, historique)
        $res4 = Reservation::create([
            'client_id' => $youssef->id,
            'vehicle_id' => $mercedes->id,
            'agence_depart_id' => $casablanca->id,
            'agence_retour_id' => $casablanca->id,
            'date_debut' => Carbon::today()->subDays(10),
            'date_fin' => Carbon::today()->subDays(7),
            'statut' => 'terminee',
            'prix_total' => 4 * $mercedes->categorie->prix_journalier, // 4 jours × 900 DH
        ]);
        Paiement::create([
            'reservation_id' => $res4->id,
            'montant' => $res4->prix_total,
            'date_paiement' => Carbon::today()->subDays(10),
            'methode_paiement' => 'virement',
            'statut' => 'paye',
        ]);
    }
}
