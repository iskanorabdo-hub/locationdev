<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Client;
use App\Models\Vehicle;
use App\Models\Agence;
use App\Http\Requests\StoreReservationRequest;
use App\Services\ReservationService;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    protected $reservationService;

    public function __construct(ReservationService $reservationService)
    {
        $this->reservationService = $reservationService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $reservations = Reservation::with(['client', 'vehicle', 'agenceDepart', 'agenceRetour'])
            ->latest()
            ->get();
            
        return view('reservations.index', compact('reservations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $clients = Client::all();
        // Load only available vehicles
        $vehicles = Vehicle::where('statut', 'disponible')->get();
        $agences = Agence::all();
        
        return view('reservations.create', compact('clients', 'vehicles', 'agences'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreReservationRequest $request)
    {
        $reservation = $this->reservationService->createReservation($request->validated());

        return redirect()->route('reservations.show', $reservation->id)
            ->with('success', 'Réservation créée avec succès. Veuillez procéder au paiement.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Reservation $reservation)
    {
        $reservation->load(['client', 'vehicle.categorie', 'agenceDepart', 'agenceRetour', 'paiements']);
        return view('reservations.show', compact('reservation'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Reservation $reservation)
    {
        // Cancel reservation
        $reservation->update(['statut' => 'annulee']);
        
        // Also make vehicle available again if it was set to rented
        if ($reservation->vehicle) {
            $reservation->vehicle->update(['statut' => 'disponible']);
        }

        return redirect()->route('reservations.index')
            ->with('success', 'Réservation annulée avec succès.');
    }
}
