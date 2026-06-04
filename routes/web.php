<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\PaiementController;
use App\Http\Middleware\CheckDisponibilite;

// Public homepage
Route::get('/', function () {
    return view('welcome');
});

// Admin panel dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Clients Resource Routes
Route::resource('clients', ClientController::class);

// Vehicles Resource Routes
Route::resource('vehicles', VehicleController::class);

// Reservations Routes - applying CheckDisponibilite middleware on store
Route::post('/reservations', [ReservationController::class, 'store'])
    ->name('reservations.store')
    ->middleware(CheckDisponibilite::class);

Route::resource('reservations', ReservationController::class)->except(['store', 'update', 'edit']);

// Payments Routes
Route::resource('paiements', PaiementController::class)->only(['index', 'create', 'store', 'show']);
