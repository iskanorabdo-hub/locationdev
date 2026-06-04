<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckDisponibilite
{
    protected $dispoService;

    public function __construct(DisponibiliteService $dispoService)
    {
        $this->dispoService = $dispoService;
    }

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $vehicleId = $request->input('vehicle_id');
        $dateDebut = $request->input('date_debut');
        $dateFin = $request->input('date_fin');

        if ($vehicleId && $dateDebut && $dateFin) {
            // Check if we are updating a reservation
            $reservation = $request->route('reservation');
            $excludeId = $reservation ? (is_object($reservation) ? $reservation->id : $reservation) : null;

            if (!$this->dispoService->checkVehiculeDispo($vehicleId, $dateDebut, $dateFin, $excludeId)) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['vehicle_id' => 'Le véhicule choisi n\'est pas disponible pour les dates sélectionnées ou n\'est pas en état de marche.']);
            }
        }

        return $next($request);
    }
}
