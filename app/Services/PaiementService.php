<?php

namespace App\Services;

use App\Models\Paiement;
use App\Models\Reservation;
use Illuminate\Support\Facades\DB;

class PaiementService
{
    /**
     * Process a payment, record it, and update the associated reservation's status.
     *
     * @param array $data
     * @return Paiement
     */
    public function processPayment(array $data): Paiement
    {
        return DB::transaction(function () use ($data) {
            $paiement = Paiement::create([
                'reservation_id' => $data['reservation_id'],
                'montant' => $data['montant'],
                'date_paiement' => $data['date_paiement'] ?? now(),
                'methode_paiement' => $data['methode_paiement'],
                'statut' => $data['statut'] ?? 'paye',
            ]);

            // If payment succeeded, automatically confirm the reservation
            if ($paiement->statut === 'paye') {
                $reservation = Reservation::find($paiement->reservation_id);
                if ($reservation && $reservation->statut === 'en_attente') {
                    $reservation->update(['statut' => 'confirmee']);
                }
            }

            return $paiement;
        });
    }
}
