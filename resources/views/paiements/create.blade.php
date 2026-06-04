@extends('layouts.app')

@section('title', 'Enregistrer un Paiement')

@section('content')
<div class="header-bar">
    <div class="header-title">
        <h1>Enregistrer un Règlement</h1>
        <p>Valider une transaction financière de location</p>
    </div>
    <div class="header-actions">
        @if($reservation)
            <a href="{{ route('reservations.show', $reservation->id) }}" class="btn btn-secondary">Retour au contrat</a>
        @else
            <a href="{{ route('paiements.index') }}" class="btn btn-secondary">Retour aux paiements</a>
        @endif
    </div>
</div>

<div class="section-panel" style="max-width: 800px;">
    <form action="{{ route('paiements.store') }}" method="POST">
        @csrf
        
        <div class="form-grid">
            @if($reservation)
                <div class="form-group" style="grid-column: span 2;">
                    <label>Réservation Sélectionnée</label>
                    <input type="hidden" name="reservation_id" value="{{ $reservation->id }}">
                    <div class="form-control" style="background:rgba(255,255,255,0.05); cursor:not-allowed;">
                        Réservation #{{ $reservation->id }} - {{ $reservation->client->prenom }} {{ $reservation->client->nom }} 
                        ({{ $reservation->vehicle->marque }} {{ $reservation->vehicle->modele }} | Total : {{ number_format($reservation->prix_total, 2) }} DH)
                    </div>
                </div>
            @else
                <div class="form-group" style="grid-column: span 2;">
                    <label for="reservation_id">Sélectionner la Réservation (Contrats en attente)</label>
                    <select name="reservation_id" id="reservation_id" class="form-control" required>
                        <option value="">Choisissez une réservation</option>
                        @foreach($reservations as $res)
                            <option value="{{ $res->id }}" {{ old('reservation_id') == $res->id ? 'selected' : '' }}>
                                Contrat #{{ $res->id }} - Client : {{ $res->client->prenom }} {{ $res->client->nom }} (Total : {{ number_format($res->prix_total, 2) }} DH)
                            </option>
                        @endforeach
                    </select>
                    @error('reservation_id')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            @endif

            <div class="form-group">
                <label for="montant">Montant à Régler (DH)</label>
                <input type="number" name="montant" id="montant" class="form-control" step="0.01" min="0.01" 
                    placeholder="120.00" value="{{ old('montant', $reservation ? $reservation->prix_total : '') }}" required>
                @error('montant')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="methode_paiement">Méthode de Paiement</label>
                <select name="methode_paiement" id="methode_paiement" class="form-control" required>
                    <option value="carte" {{ old('methode_paiement') == 'carte' ? 'selected' : '' }}>Carte Bancaire</option>
                    <option value="especes" {{ old('methode_paiement') == 'especes' ? 'selected' : '' }}>Espèces</option>
                    <option value="virement" {{ old('methode_paiement') == 'virement' ? 'selected' : '' }}>Virement</option>
                </select>
                @error('methode_paiement')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="date_paiement">Date et Heure du Paiement</label>
                <input type="datetime-local" name="date_paiement" id="date_paiement" class="form-control" 
                    value="{{ old('date_paiement', date('Y-m-d\TH:i')) }}">
                @error('date_paiement')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="statut">Statut de la Transaction</label>
                <select name="statut" id="statut" class="form-control" required>
                    <option value="paye" {{ old('statut') == 'paye' ? 'selected' : '' }}>Payé (Approuvé)</option>
                    <option value="en_attente" {{ old('statut') == 'en_attente' ? 'selected' : '' }}>En Attente</option>
                    <option value="echoue" {{ old('statut') == 'echoue' ? 'selected' : '' }}>Échoué / Refusé</option>
                </select>
                @error('statut')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div style="display:flex; justify-content:flex-end; gap:1rem; margin-top:2rem;">
            <button type="reset" class="btn btn-secondary">Réinitialiser</button>
            <button type="submit" class="btn btn-primary">Enregistrer le Règlement</button>
        </div>
    </form>
</div>
@endsection
