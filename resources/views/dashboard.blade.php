@extends('layouts.app')

@section('title', 'Tableau de Bord')

@section('content')
<div class="header-bar">
    <div class="header-title">
        <h1>Tableau de Bord</h1>
        <p>Vue d'ensemble de l'activité — LocationMaroc</p>
    </div>
    <div class="header-actions">
        <a href="{{ route('reservations.create') }}" class="btn btn-primary">
            <svg style="width:16px;height:16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Nouvelle Réservation
        </a>
    </div>
</div>

<!-- Statistiques -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-info">
            <h3>Clients</h3>
            <div class="stat-value">{{ $clientsCount }}</div>
        </div>
        <div class="stat-icon blue">
            <svg style="width:24px;height:24px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-info">
            <h3>Véhicules</h3>
            <div class="stat-value">{{ $vehiclesCount }}</div>
        </div>
        <div class="stat-icon green">
            <svg style="width:24px;height:24px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l2.414 2.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path></svg>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-info">
            <h3>Locations Actives</h3>
            <div class="stat-value">{{ $activeRentalsCount }}</div>
        </div>
        <div class="stat-icon yellow">
            <svg style="width:24px;height:24px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-info">
            <h3>Chiffre d'Affaires (Mois)</h3>
            <div class="stat-value">{{ number_format($monthlyRevenue, 2, ',', ' ') }} DH</div>
        </div>
        <div class="stat-icon purple">
            <svg style="width:24px;height:24px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        </div>
    </div>
</div>

<div class="dashboard-sections">
    <!-- Réservations récentes -->
    <div class="section-panel">
        <div class="panel-header">
            <h2>Réservations Récentes</h2>
            <a href="{{ route('reservations.index') }}" class="btn btn-secondary btn-sm">Voir tout</a>
        </div>
        <div class="table-wrapper">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Client</th>
                        <th>Véhicule</th>
                        <th>Dates</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentReservations as $res)
                        <tr>
                            <td>
                                <strong>{{ $res->client->prenom }} {{ $res->client->nom }}</strong>
                                <div style="font-size:0.8rem;color:var(--text-secondary);">{{ $res->client->email }}</div>
                            </td>
                            <td>{{ $res->vehicle->marque }} {{ $res->vehicle->modele }}</td>
                            <td>
                                <div style="font-size:0.9rem;">Du {{ $res->date_debut->format('d/m/Y') }}</div>
                                <div style="font-size:0.8rem;color:var(--text-secondary);">Au {{ $res->date_fin->format('d/m/Y') }}</div>
                            </td>
                            <td>
                                @if($res->statut === 'en_attente')
                                    <span class="badge badge-warning">En attente</span>
                                @elseif($res->statut === 'confirmee')
                                    <span class="badge badge-success">Confirmée</span>
                                @elseif($res->statut === 'terminee')
                                    <span class="badge badge-primary">Terminée</span>
                                @else
                                    <span class="badge badge-danger">Annulée</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('reservations.show', $res->id) }}" class="btn btn-secondary btn-sm">Gérer</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center;color:var(--text-muted);">Aucune réservation récente.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Paiements récents -->
    <div class="section-panel">
        <div class="panel-header">
            <h2>Règlements Récents</h2>
            <a href="{{ route('paiements.index') }}" class="btn btn-secondary btn-sm">Voir tout</a>
        </div>
        <div class="table-wrapper">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Client</th>
                        <th>Montant</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentPayments as $pay)
                        <tr>
                            <td>
                                <strong>{{ $pay->reservation->client->prenom }} {{ $pay->reservation->client->nom }}</strong>
                            </td>
                            <td><strong>{{ number_format($pay->montant, 2, ',', ' ') }} DH</strong></td>
                            <td>
                                @if($pay->statut === 'paye')
                                    <span class="badge badge-success">Payé</span>
                                @elseif($pay->statut === 'en_attente')
                                    <span class="badge badge-warning">En attente</span>
                                @else
                                    <span class="badge badge-danger">Échoué</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" style="text-align:center;color:var(--text-muted);">Aucun règlement récent.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
