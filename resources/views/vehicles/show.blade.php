@extends('layouts.app')

@section('title', 'Détails du Véhicule')

@section('content')
<div class="header-bar">
    <div class="header-title">
        <h1>Fiche Véhicule</h1>
        <p>Consulter les spécifications et l'historique d'exploitation</p>
    </div>
    <div class="header-actions">
        <a href="{{ route('vehicles.index') }}" class="btn btn-secondary">Retour au parc</a>
        <a href="{{ route('vehicles.edit', $vehicle->id) }}" class="btn btn-primary" style="background:var(--warning);">Modifier</a>
    </div>
</div>

<div class="details-grid">
    <!-- Vehicle Info Card -->
    <div class="details-card">
        <h2 style="margin-bottom:1.5rem;">Spécifications</h2>
        <div class="details-list">
            <div class="details-item">
                <span class="details-label">Marque</span>
                <span class="details-value">{{ $vehicle->marque }}</span>
            </div>
            <div class="details-item">
                <span class="details-label">Modèle</span>
                <span class="details-value">{{ $vehicle->modele }}</span>
            </div>
            <div class="details-item">
                <span class="details-label">Immatriculation</span>
                <span class="details-value"><code>{{ $vehicle->immatriculation }}</code></span>
            </div>
            <div class="details-item">
                <span class="details-label">Catégorie</span>
                <span class="details-value">
                    {{ $vehicle->categorie->nom }}
                    <span style="font-size:0.85rem;color:var(--text-secondary);display:block;">
                        Tarif : {{ number_format($vehicle->categorie->prix_journalier, 2, ',', ' ') }} DH / jour
                    </span>
                </span>
            </div>
            <div class="details-item">
                <span class="details-label">Agence d'Attache</span>
                <span class="details-value">{{ $vehicle->agence->nom }} ({{ $vehicle->agence->ville }})</span>
            </div>
            <div class="details-item">
                <span class="details-label">Statut Actuel</span>
                <span class="details-value">
                    @if($vehicle->statut === 'disponible')
                        <span class="badge badge-success">Disponible</span>
                    @elseif($vehicle->statut === 'loue')
                        <span class="badge badge-primary">Loué</span>
                    @else
                        <span class="badge badge-danger">Maintenance</span>
                    @endif
                </span>
            </div>
        </div>
    </div>

    <!-- Exploitation History -->
    <div class="section-panel">
        <h2 style="margin-bottom:1.5rem;">Historique d'Exploitation</h2>
        
        <div class="table-wrapper">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Client</th>
                        <th>Dates</th>
                        <th>Coût Total</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vehicle->reservations as $res)
                        <tr>
                            <td>
                                <strong>{{ $res->client->prenom }} {{ $res->client->nom }}</strong>
                                <div style="font-size:0.8rem;color:var(--text-secondary);">{{ $res->client->email }}</div>
                            </td>
                            <td>
                                <div style="font-size:0.9rem;">Du {{ $res->date_debut->format('d/m/Y') }}</div>
                                <div style="font-size:0.8rem;color:var(--text-secondary);">Au {{ $res->date_fin->format('d/m/Y') }}</div>
                            </td>
                            <td><strong>{{ number_format($res->prix_total, 2, ',', ' ') }} DH</strong></td>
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
                                <a href="{{ route('reservations.show', $res->id) }}" class="btn btn-secondary btn-sm">Voir</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center;color:var(--text-muted);padding:2rem;">Ce véhicule n'a encore fait l'objet d'aucune réservation.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
