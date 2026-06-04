@extends('layouts.app')

@section('title', 'Modifier Client')

@section('content')
<div class="header-bar">
    <div class="header-title">
        <h1>Modifier Client</h1>
        <p>Mettre à jour les informations de {{ $client->prenom }} {{ $client->nom }}</p>
    </div>
    <div class="header-actions">
        <a href="{{ route('clients.index') }}" class="btn btn-secondary">Retour à la liste</a>
    </div>
</div>

<div class="section-panel" style="max-width: 800px;">
    <form action="{{ route('clients.update', $client->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="form-grid">
            <div class="form-group">
                <label for="nom">Nom</label>
                <input type="text" name="nom" id="nom" class="form-control" value="{{ old('nom', $client->nom) }}" required>
                @error('nom')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="prenom">Prénom</label>
                <input type="text" name="prenom" id="prenom" class="form-control" value="{{ old('prenom', $client->prenom) }}" required>
                @error('prenom')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Adresse Email</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $client->email) }}" required>
                @error('email')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="telephone">Téléphone</label>
                <input type="text" name="telephone" id="telephone" class="form-control" value="{{ old('telephone', $client->telephone) }}" required>
                @error('telephone')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group" style="grid-column: span 2;">
                <label for="permis_conduire">Numéro de Permis de Conduire</label>
                <input type="text" name="permis_conduire" id="permis_conduire" class="form-control" value="{{ old('permis_conduire', $client->permis_conduire) }}" required>
                @error('permis_conduire')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div style="display:flex; justify-content:flex-end; gap:1rem; margin-top:2rem;">
            <a href="{{ route('clients.index') }}" class="btn btn-secondary">Annuler</a>
            <button type="submit" class="btn btn-primary">Enregistrer les Modifications</button>
        </div>
    </form>
</div>
@endsection
