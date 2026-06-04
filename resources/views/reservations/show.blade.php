@extends('layouts.app')

@section('title', 'Détails de la Réservation')

@section('content')
<div class="header-bar">
    <div class="header-title">
        <h1>Réservation #{{ $reservation->id }}</h1>
        <p>Contrat et détails de facturation</p>
    </div>
    <div class="header-actions">
        <a href="{{ route('reservations.index') }}" class="btn btn-secondary">Retour à la liste</a>
        
        @if($reservation->statut === 'en_attente')
            <a href="{{ route('paiements.create', ['reservation_id' => $reservation->id]) }}" class="btn btn-primary">
                Procéder au Règlement
            </a>
        @endif
    </div>
</div>

<div class="details-grid">
    <!-- Contract Details -->
    <div class="details-card">
        <h2 style="margin-bottom:1.5rem;">Détails du Contrat</h2>
        
        <div class="details-list">
            <div class="details-item">
                <span class="details-label">Client</span>
                <span class="details-value">
                    <a href="{{ route('clients.show', $reservation->client->id) }}" style="color:var(--primary);text-decoration:none;">
                        {{ $reservation->client->prenom }} {{ $reservation->client->nom }}
                    </a>
                </span>
            </div>
            
            <div class="details-item">
                <span class="details-label">Véhicule</span>
                <span class="details-value">
                    <a href="{{ route('vehicles.show', $reservation->vehicle->id) }}" style="color:var(--primary);text-decoration:none;">
                        {{ $reservation->vehicle->marque }} {{ $reservation->vehicle->modele }}
                    </a>
                    <span style="font-size:0.85rem;color:var(--text-secondary);display:block;">
                        Immatriculation : <code>{{ $reservation->vehicle->immatriculation }}</code>
                    </span>
                </span>
            </div>

            <div class="details-item">
                <span class="details-label">Dates de Location</span>
                <span class="details-value">
                    Du {{ $reservation->date_debut->format('d/m/Y') }}<br>
                    Au {{ $reservation->date_fin->format('d/m/Y') }}
                    <span style="font-size:0.85rem;color:var(--text-secondary);display:block;margin-top:0.25rem;">
                        Durée : 
                        @php
                            $diff = $reservation->date_debut->diffInDays($reservation->date_fin) + 1;
                            echo $diff . ' jour' . ($diff > 1 ? 's' : '');
                        @endphp
                    </span>
                </span>
            </div>

            <div class="details-item">
                <span class="details-label">Itinéraire</span>
                <span class="details-value" style="font-size:0.95rem;">
                    Départ : {{ $reservation->agenceDepart->nom }} ({{ $reservation->agenceDepart->ville }})<br>
                    Retour : {{ $reservation->agenceRetour->nom }} ({{ $reservation->agenceRetour->ville }})
                </span>
            </div>

            <div class="details-item">
                <span class="details-label">Statut Contrat</span>
                <span class="details-value">
                    @if($reservation->statut === 'en_attente')
                        <span class="badge badge-warning">En attente</span>
                    @elseif($reservation->statut === 'confirmee')
                        <span class="badge badge-success">Confirmée</span>
                    @elseif($reservation->statut === 'terminee')
                        <span class="badge badge-primary">Terminée</span>
                    @else
                        <span class="badge badge-danger">Annulée</span>
                    @endif
                </span>
            </div>

            <div class="details-item" style="border-bottom:none;">
                <span class="details-label">Montant Total</span>
                <span class="details-value" style="font-size:1.5rem;font-weight:800;color:var(--primary);">
                    {{ number_format($reservation->prix_total, 2, ',', ' ') }} DH
                </span>
            </div>
        </div>
    </div>

    <!-- Payments Panel -->
    <div class="section-panel">
        <div class="panel-header">
            <h2>Paiements Associés</h2>
        </div>
        
        <div class="table-wrapper">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>ID Paiement</th>
                        <th>Date de Transaction</th>
                        <th>Méthode</th>
                        <th>Montant</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reservation->paiements as $pay)
                        <tr>
                            <td>#{{ $pay->id }}</td>
                            <td>{{ $pay->date_paiement ? $pay->date_paiement->format('d/m/Y H:i') : $pay->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                @if($pay->methode_paiement === 'carte')
                                    Carte Bancaire
                                @elseif($pay->methode_paiement === 'especes')
                                    Espèces
                                @else
                                    Virement
                                @endif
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
                            <td colspan="5" style="text-align:center;color:var(--text-muted);padding:2rem;">Aucun paiement enregistré pour cette réservation.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($reservation->statut === 'en_attente')
            <div style="margin-top:2rem;padding:1.5rem;border:1px dashed var(--border-color);border-radius:12px;background:rgba(99, 102, 241, 0.05);text-align:center;">
                <h4 style="margin-bottom:0.5rem;color:var(--text-primary);">Règlement en attente</h4>
                <p style="font-size:0.9rem;color:var(--text-secondary);margin-bottom:1.25rem;">
                    Pour valider définitivement la réservation et bloquer le véhicule, veuillez enregistrer le paiement total de <strong>{{ number_format($reservation->prix_total, 2, ',', ' ') }} DH</strong>.
                </p>
                <a href="{{ route('paiements.create', ['reservation_id' => $reservation->id]) }}" class="btn btn-primary">
                    Enregistrer le Règlement
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
