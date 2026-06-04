<?php

namespace App\Services;

use App\Models\Reservation;
use App\Models\Vehicle;
use Carbon\Carbon;

class ReservationService
{
    /**
     * Calculate the total price of a reservation based on daily rate.
     *
     * @param int $vehicleId
     * @param string $dateDebut
     * @param string $dateFin
     * @return float
     */
    public function calculateTotalPrice($vehicleId, $dateDebut, $dateFin): float
    {
        $vehicle = Vehicle::with('categorie')->find($vehicleId);
        if (!$vehicle) {
            return 0.0;
        }

        $start = Carbon::parse($dateDebut);
        $end = Carbon::parse($dateFin);
        // Include both start and end days
        $days = $start->diffInDays($end) + 1;
        $days = max(1, $days);

        return (float) ($days * $vehicle->categorie->prix_journalier);
    }

    /**
     * Create a new reservation with calculated total price.
     *
     * @param array $data
     * @return Reservation
     */
    public function createReservation(array $data): Reservation
    {
        $data['prix_total'] = $this->calculateTotalPrice(
            $data['vehicle_id'],
            $data['date_debut'],
            $data['date_fin']
        );
        
        $data['statut'] = $data['statut'] ?? 'en_attente';

        return Reservation::create($data);
    }
}
