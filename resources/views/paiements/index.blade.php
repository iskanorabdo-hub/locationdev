@extends('layouts.app')

@section('title', 'Suivi des Paiements')

@section('content')
<div class="header-bar">
    <div class="header-title">
        <h1>Paiements</h1>
        <p>Historique des transactions de règlement de location</p>
    </div>
    <div class="header-actions">
        <a href="{{ route('paiements.create') }}" class="btn btn-primary">
            <svg style="width:16px;height:16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Enregistrer un Règlement
        </a>
    </div>
</div>

<div class="section-panel">
    <div class="table-wrapper">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Réf Paiement</th>
                    <th>Réservation</th>
                    <th>Client</th>
                    <th>Méthode</th>
                    <th>Date de Paiement</th>
                    <th>Montant</th>
                    <th>Statut</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($paiements as $pay)
                    <tr>
                        <td><strong>#{{ $pay->id }}</strong></td>
                        <td>
                            <a href="{{ route('reservations.show', $pay->reservation_id) }}" style="color:var(--primary);text-decoration:none;">
                                Réservation #{{ $pay->reservation_id }}
                            </a>
                        </td>
                        <td>{{ $pay->reservation->client->prenom }} {{ $pay->reservation->client->nom }}</td>
                        <td>
                            @if($pay->methode_paiement === 'carte')
                                Carte Bancaire
                            @elseif($pay->methode_paiement === 'especes')
                                Espèces
                            @else
                                Virement
                            @endif
                        </td>
                        <td>{{ $pay->date_paiement ? $pay->date_paiement->format('d/m/Y H:i') : $pay->created_at->format('d/m/Y H:i') }}</td>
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
                        <td style="text-align: right;">
                            <a href="{{ route('paiements.show', $pay->id) }}" class="btn btn-secondary btn-sm">Consulter reçu</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align:center;color:var(--text-muted);padding:2rem;">Aucun règlement enregistré.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
