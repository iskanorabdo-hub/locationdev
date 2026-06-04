<?php

namespace App\Http\Controllers;

use App\Models\Paiement;
use App\Models\Reservation;
use App\Http\Requests\StorePaiementRequest;
use App\Services\PaiementService;
use Illuminate\Http\Request;

class PaiementController extends Controller
{
    protected $paiementService;

    public function __construct(PaiementService $paiementService)
    {
        $this->paiementService = $paiementService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $paiements = Paiement::with('reservation.client')->latest()->get();
        return view('paiements.index', compact('paiements'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $reservationId = $request->query('reservation_id');
        $reservation = null;
        
        if ($reservationId) {
            $reservation = Reservation::findOrFail($reservationId);
        }

        $reservations = Reservation::where('statut', 'en_attente')->get();

        return view('paiements.create', compact('reservation', 'reservations'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePaiementRequest $request)
    {
        $paiement = $this->paiementService->processPayment($request->validated());

        return redirect()->route('paiements.show', $paiement->id)
            ->with('success', 'Paiement effectué avec succès et réservation confirmée.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Paiement $paiement)
    {
        $paiement->load('reservation.client', 'reservation.vehicle');
        return view('paiements.show', compact('paiement'));
    }
}
