@extends('layouts.app')

@section('title', 'Détails du Client')

@section('content')
<div class="header-bar">
    <div class="header-title">
        <h1>Profil Client</h1>
        <p>Consulter les détails et l'historique de location</p>
    </div>
    <div class="header-actions">
        <a href="{{ route('clients.index') }}" class="btn btn-secondary">Retour à la liste</a>
        <a href="{{ route('clients.edit', $client->id) }}" class="btn btn-primary" style="background:var(--warning);">Modifier</a>
    </div>
</div>

<div class="details-grid">
    <!-- Client Info Card -->
    <div class="details-card">
        <h2 style="margin-bottom:1.5rem;">Informations Générales</h2>
        <div class="details-list">
            <div class="details-item">
                <span class="details-label">Nom</span>
                <span class="details-value">{{ $client->nom }}</span>
            </div>
            <div class="details-item">
                <span class="details-label">Prénom</span>
                <span class="details-value">{{ $client->prenom }}</span>
            </div>
            <div class="details-item">
                <span class="details-label">Email</span>
                <span class="details-value">{{ $client->email }}</span>
            </div>
            <div class="details-item">
                <span class="details-label">Téléphone</span>
                <span class="details-value">{{ $client->telephone }}</span>
            </div>
            <div class="details-item">
                <span class="details-label">N° Permis de Conduire</span>
                <span class="details-value"><code>{{ $client->permis_conduire }}</code></span>
            </div>
            <div class="details-item">
                <span class="details-label">Inscrit le</span>
                <span class="details-value">{{ $client->created_at->format('d/m/Y H:i') }}</span>
            </div>
        </div>
    </div>

    <!-- Rental History -->
    <div class="section-panel">
        <h2 style="margin-bottom:1.5rem;">Historique de Réservations</h2>
        
        <div class="table-wrapper">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Véhicule</th>
                        <th>Dates</th>
                        <th>Coût Total</th>
                        <th>Statut</th>
                        <th>Règlement</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($client->reservations as $res)
                        <tr>
                            <td>
                                <strong>{{ $res->vehicle->marque }} {{ $res->vehicle->modele }}</strong>
                                <div style="font-size:0.8rem;color:var(--text-secondary);">{{ $res->vehicle->immatriculation }}</div>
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
                                @php
                                    $totalPaid = $res->paiements->where('statut', 'paye')->sum('montant');
                                @endphp
                                @if($totalPaid >= $res->prix_total)
                                    <span class="badge badge-success">Soldé</span>
                                @elseif($totalPaid > 0)
                                    <span class="badge badge-warning">Partiel ({{ number_format($totalPaid, 2) }}DH)</span>
                                @else
                                    <span class="badge badge-danger">Non Payé</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('reservations.show', $res->id) }}" class="btn btn-secondary btn-sm">Voir</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center;color:var(--text-muted);padding:2rem;">Aucune réservation enregistrée pour ce client.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
