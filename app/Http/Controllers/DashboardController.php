<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Vehicle;
use App\Models\Location;
use App\Models\Reservation;
use App\Models\Paiement;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Display the administration dashboard.
     */
    public function index()
    {
        $clientsCount = Client::count();
        $vehiclesCount = Vehicle::count();
        
        // Active rentals count (Location uses the global scope where status is 'confirmee')
        $activeRentalsCount = Location::count();

        // Monthly revenue calculation
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();
        $monthlyRevenue = Paiement::where('statut', 'paye')
            ->whereBetween('date_paiement', [$startOfMonth, $endOfMonth])
            ->sum('montant');

        $recentReservations = Reservation::with(['client', 'vehicle'])
            ->latest()
            ->take(5)
            ->get();

        $recentPayments = Paiement::with('reservation.client')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'clientsCount',
            'vehiclesCount',
            'activeRentalsCount',
            'monthlyRevenue',
            'recentReservations',
            'recentPayments'
        ));
    }
}
