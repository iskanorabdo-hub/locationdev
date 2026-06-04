@extends('layouts.app')

@section('title', 'Modifier Véhicule')

@section('content')
<div class="header-bar">
    <div class="header-title">
        <h1>Modifier Véhicule</h1>
        <p>Mettre à jour les informations du véhicule {{ $vehicle->marque }} {{ $vehicle->modele }}</p>
    </div>
    <div class="header-actions">
        <a href="{{ route('vehicles.index') }}" class="btn btn-secondary">Retour au parc</a>
    </div>
</div>

<div class="section-panel" style="max-width: 800px;">
    <form action="{{ route('vehicles.update', $vehicle->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="form-grid">
            <div class="form-group">
                <label for="marque">Marque</label>
                <input type="text" name="marque" id="marque" class="form-control" value="{{ old('marque', $vehicle->marque) }}" required>
                @error('marque')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="modele">Modèle</label>
                <input type="text" name="modele" id="modele" class="form-control" value="{{ old('modele', $vehicle->modele) }}" required>
                @error('modele')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="immatriculation">Immatriculation</label>
                <input type="text" name="immatriculation" id="immatriculation" class="form-control" value="{{ old('immatriculation', $vehicle->immatriculation) }}" required>
                @error('immatriculation')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="categorie_id">Catégorie</label>
                <select name="categorie_id" id="categorie_id" class="form-control" required>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('categorie_id', $vehicle->categorie_id) == $cat->id ? 'selected' : '' }}>
                            {{ $cat->nom }} ({{ number_format($cat->prix_journalier, 2) }} DH/jour)
                        </option>
                    @endforeach
                </select>
                @error('categorie_id')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="agence_id">Agence d'Attache</label>
                <select name="agence_id" id="agence_id" class="form-control" required>
                    @foreach($agences as $ag)
                        <option value="{{ $ag->id }}" {{ old('agence_id', $vehicle->agence_id) == $ag->id ? 'selected' : '' }}>
                            {{ $ag->nom }} ({{ $ag->ville }})
                        </option>
                    @endforeach
                </select>
                @error('agence_id')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="statut">Statut</label>
                <select name="statut" id="statut" class="form-control" required>
                    <option value="disponible" {{ old('statut', $vehicle->statut) == 'disponible' ? 'selected' : '' }}>Disponible</option>
                    <option value="loue" {{ old('statut', $vehicle->statut) == 'loue' ? 'selected' : '' }}>Loué</option>
                    <option value="maintenance" {{ old('statut', $vehicle->statut) == 'maintenance' ? 'selected' : '' }}>En Maintenance</option>
                </select>
                @error('statut')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div style="display:flex; justify-content:flex-end; gap:1rem; margin-top:2rem;">
            <a href="{{ route('vehicles.index') }}" class="btn btn-secondary">Annuler</a>
            <button type="submit" class="btn btn-primary">Enregistrer les Modifications</button>
        </div>
    </form>
</div>
@endsection
