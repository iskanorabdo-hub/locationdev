@extends('layouts.app')

@section('title', 'Nouvelle Réservation')

@section('content')
<div class="header-bar">
    <div class="header-title">
        <h1>Nouvelle Réservation</h1>
        <p>Créer un contrat de réservation de véhicule</p>
    </div>
    <div class="header-actions">
        <a href="{{ route('reservations.index') }}" class="btn btn-secondary">Retour à la liste</a>
    </div>
</div>

<div class="section-panel" style="max-width: 800px;">
    <form action="{{ route('reservations.store') }}" method="POST">
        @csrf
        
        <div class="form-grid">
            <div class="form-group">
                <label for="client_id">Client</label>
                <select name="client_id" id="client_id" class="form-control" required>
                    <option value="">Sélectionnez un client</option>
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>
                            {{ $client->prenom }} {{ $client->nom }} (Permis: {{ $client->permis_conduire }})
                        </option>
                    @endforeach
                </select>
                @error('client_id')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="vehicle_id">Véhicule (Uniquement Disponibles)</label>
                <select name="vehicle_id" id="vehicle_id" class="form-control" required>
                    <option value="">Sélectionnez un véhicule</option>
                    @foreach($vehicles as $vehicle)
                        <option value="{{ $vehicle->id }}" {{ old('vehicle_id') == $vehicle->id ? 'selected' : '' }}>
                            {{ $vehicle->marque }} {{ $vehicle->modele }} - [{{ $vehicle->immatriculation }}] ({{ $vehicle->categorie->nom }}: {{ number_format($vehicle->categorie->prix_journalier, 2) }} DH/j)
                        </option>
                    @endforeach
                </select>
                @error('vehicle_id')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="agence_depart_id">Agence de Départ</label>
                <select name="agence_depart_id" id="agence_depart_id" class="form-control" required>
                    <option value="">Sélectionnez l'agence de départ</option>
                    @foreach($agences as $ag)
                        <option value="{{ $ag->id }}" {{ old('agence_depart_id') == $ag->id ? 'selected' : '' }}>
                            {{ $ag->nom }} ({{ $ag->ville }})
                        </option>
                    @endforeach
                </select>
                @error('agence_depart_id')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="agence_retour_id">Agence de Retour</label>
                <select name="agence_retour_id" id="agence_retour_id" class="form-control" required>
                    <option value="">Sélectionnez l'agence de retour</option>
                    @foreach($agences as $ag)
                        <option value="{{ $ag->id }}" {{ old('agence_retour_id') == $ag->id ? 'selected' : '' }}>
                            {{ $ag->nom }} ({{ $ag->ville }})
                        </option>
                    @endforeach
                </select>
                @error('agence_retour_id')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="date_debut">Date de Début</label>
                <input type="date" name="date_debut" id="date_debut" class="form-control" value="{{ old('date_debut') }}" required>
                @error('date_debut')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="date_fin">Date de Fin</label>
                <input type="date" name="date_fin" id="date_fin" class="form-control" value="{{ old('date_fin') }}" required>
                @error('date_fin')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div style="display:flex; justify-content:flex-end; gap:1rem; margin-top:2rem;">
            <button type="reset" class="btn btn-secondary">Réinitialiser</button>
            <button type="submit" class="btn btn-primary">Créer la Réservation</button>
        </div>
    </form>
</div>
@endsection
