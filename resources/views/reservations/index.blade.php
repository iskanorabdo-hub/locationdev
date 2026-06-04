@extends('layouts.app')

@section('title', 'Gestion des Réservations')

@section('content')
<div class="header-bar">
    <div class="header-title">
        <h1>Réservations</h1>
        <p>Suivi et enregistrement des contrats de location</p>
    </div>
    <div class="header-actions">
        <a href="{{ route('reservations.create') }}" class="btn btn-primary">
            <svg style="width:16px;height:16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Nouvelle Réservation
        </a>
    </div>
</div>

<div class="section-panel">
    <div class="table-wrapper">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Client</th>
                    <th>Véhicule</th>
                    <th>Départ / Retour</th>
                    <th>Dates</th>
                    <th>Total</th>
                    <th>Statut</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reservations as $res)
                    <tr>
                        <td>
                            <strong>{{ $res->client->prenom }} {{ $res->client->nom }}</strong>
                            <div style="font-size:0.8rem;color:var(--text-secondary);">Permis : {{ $res->client->permis_conduire }}</div>
                        </td>
                        <td>
                            <strong>{{ $res->vehicle->marque }}</strong> {{ $res->vehicle->modele }}
                            <div style="font-size:0.8rem;color:var(--text-secondary);">Immat : {{ $res->vehicle->immatriculation }}</div>
                        </td>
                        <td>
                            <div style="font-size:0.9rem;">De : {{ $res->agenceDepart->nom }}</div>
                            <div style="font-size:0.8rem;color:var(--text-secondary);">À : {{ $res->agenceRetour->nom }}</div>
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
                        <td style="text-align: right;">
                            <div style="display:inline-flex;gap:0.5rem;">
                                <a href="{{ route('reservations.show', $res->id) }}" class="btn btn-secondary btn-sm">Consulter</a>
                                
                                @if($res->statut === 'en_attente')
                                    <form action="{{ route('reservations.destroy', $res->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir annuler cette réservation ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Annuler</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center;color:var(--text-muted);padding:2rem;">Aucune réservation enregistrée.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
