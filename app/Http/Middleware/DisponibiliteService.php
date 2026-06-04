<?php

namespace App\Http\Middleware;

use App\Models\Vehicle;
use App\Models\Reservation;

class DisponibiliteService
{
    /**
     * Check if a vehicle is available for a specified date range.
     *
     * @param int $vehicleId
     * @param string|\DateTime $dateDebut
     * @param string|\DateTime $dateFin
     * @param int|null $excludeReservationId
     * @return bool
     */
    public function checkVehiculeDispo($vehicleId, $dateDebut, $dateFin, $excludeReservationId = null): bool
    {
        $vehicle = Vehicle::find($vehicleId);
        if (!$vehicle || $vehicle->statut !== 'disponible') {
            return false;
        }

        $dateDebut = date('Y-m-d', strtotime($dateDebut));
        $dateFin = date('Y-m-d', strtotime($dateFin));

        // Overlapping reservation logic:
        // A reservation overlaps if (StartA <= EndB) and (EndA >= StartB)
        $overlapping = Reservation::where('vehicle_id', $vehicleId)
            ->whereIn('statut', ['en_attente', 'confirmee'])
            ->where(function ($query) use ($dateDebut, $dateFin) {
                $query->where(function ($q) use ($dateDebut, $dateFin) {
                    $q->where('date_debut', '<=', $dateFin)
                      ->where('date_fin', '>=', $dateDebut);
                });
            });

        if ($excludeReservationId) {
            $overlapping->where('id', '!=', $excludeReservationId);
        }

        return $overlapping->count() === 0;
    }
}
