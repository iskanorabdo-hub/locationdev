@extends('layouts.app')

@section('title', 'Nouveau Client')

@section('content')
<div class="header-bar">
    <div class="header-title">
        <h1>Nouveau Client</h1>
        <p>Enregistrer un nouveau client dans la base de données</p>
    </div>
    <div class="header-actions">
        <a href="{{ route('clients.index') }}" class="btn btn-secondary">Retour à la liste</a>
    </div>
</div>

<div class="section-panel" style="max-width: 800px;">
    <form action="{{ route('clients.store') }}" method="POST">
        @csrf
        <div class="form-grid">
            <div class="form-group">
                <label for="nom">Nom</label>
                <input type="text" name="nom" id="nom" class="form-control" placeholder="Dupont" value="{{ old('nom') }}" required>
                @error('nom')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="prenom">Prénom</label>
                <input type="text" name="prenom" id="prenom" class="form-control" placeholder="Jean" value="{{ old('prenom') }}" required>
                @error('prenom')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Adresse Email</label>
                <input type="email" name="email" id="email" class="form-control" placeholder="jean.dupont@example.com" value="{{ old('email') }}" required>
                @error('email')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="telephone">Téléphone</label>
                <input type="text" name="telephone" id="telephone" class="form-control" placeholder="0601020304" value="{{ old('telephone') }}" required>
                @error('telephone')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group" style="grid-column: span 2;">
                <label for="permis_conduire">Numéro de Permis de Conduire</label>
                <input type="text" name="permis_conduire" id="permis_conduire" class="form-control" placeholder="12A345678" value="{{ old('permis_conduire') }}" required>
                @error('permis_conduire')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div style="display:flex; justify-content:flex-end; gap:1rem; margin-top:2rem;">
            <button type="reset" class="btn btn-secondary">Réinitialiser</button>
            <button type="submit" class="btn btn-primary">Enregistrer le Client</button>
        </div>
    </form>
</div>
@endsection
