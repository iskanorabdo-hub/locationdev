@extends('layouts.app')

@section('title', 'Parc Automobile — LocationMaroc')

@section('content')
<div class="header-bar">
    <div class="header-title">
        <h1>Véhicules</h1>
        <p>Gestion et statut du parc automobile — Maroc</p>
    </div>
    <div class="header-actions">
        <a href="{{ route('vehicles.create') }}" class="btn btn-primary">
            <svg style="width:16px;height:16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Ajouter un Véhicule
        </a>
    </div>
</div>

@if($vehicles->isEmpty())
    <div class="section-panel" style="text-align:center;padding:4rem 2rem;color:var(--text-muted);">
        <svg style="width:64px;height:64px;margin:0 auto 1rem;opacity:0.3;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10l2 2m8-2H5m8 0l2 2m0-2V8a1 1 0 011-1h2.586l2.414 2.414A1 1 0 0121 10v6l-2 2"></path></svg>
        <p style="font-size:1.1rem;">Aucun véhicule dans le parc automobile.</p>
        <a href="{{ route('vehicles.create') }}" class="btn btn-primary" style="margin-top:1.5rem;">Ajouter le premier véhicule</a>
    </div>
@else
    <div class="vehicle-grid">
        @foreach($vehicles as $vehicle)
        <div class="vehicle-card">
            <!-- Photo Section -->
            <div class="vehicle-card-photo">
                @if($vehicle->photo_url)
                    <img src="{{ $vehicle->photo_url }}" alt="{{ $vehicle->marque }} {{ $vehicle->modele }}" class="vehicle-img">
                @else
                    <div class="vehicle-img-placeholder">
                        <svg style="width:56px;height:56px;opacity:0.4;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l2.414 2.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path></svg>
                        <span style="font-size:0.8rem;color:var(--text-muted);margin-top:0.5rem;">Aucune photo</span>
                    </div>
                @endif

                <!-- Status Badge overlaid on photo -->
                <div class="vehicle-status-badge">
                    @if($vehicle->statut === 'disponible')
                        <span class="badge badge-success">✓ Disponible</span>
                    @elseif($vehicle->statut === 'loue')
                        <span class="badge badge-primary">🔑 Loué</span>
                    @else
                        <span class="badge badge-danger">⚙ Maintenance</span>
                    @endif
                </div>
            </div>

            <!-- Info Section -->
            <div class="vehicle-card-body">
                <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:0.5rem;">
                    <div>
                        <h3 style="font-size:1.15rem;font-weight:700;margin-bottom:0.1rem;">{{ $vehicle->marque }} {{ $vehicle->modele }}</h3>
                        <code style="font-size:0.78rem;background:rgba(255,255,255,0.06);padding:0.2rem 0.5rem;border-radius:4px;color:var(--text-secondary);">{{ $vehicle->immatriculation }}</code>
                    </div>
                    <div style="text-align:right;">
                        <div style="font-size:1.2rem;font-weight:800;color:var(--primary);">{{ number_format($vehicle->categorie->prix_journalier, 0, ',', ' ') }} DH</div>
                        <div style="font-size:0.75rem;color:var(--text-secondary);">/ jour</div>
                    </div>
                </div>

                <div style="display:flex;gap:0.5rem;flex-wrap:wrap;margin:0.75rem 0;font-size:0.82rem;color:var(--text-secondary);">
                    <span style="background:rgba(99,102,241,0.12);color:#a5b4fc;padding:0.25rem 0.6rem;border-radius:20px;">{{ $vehicle->categorie->nom }}</span>
                    <span style="background:rgba(255,255,255,0.05);padding:0.25rem 0.6rem;border-radius:20px;">📍 {{ $vehicle->agence->ville }}</span>
                </div>

                <!-- Actions -->
                <div style="display:flex;gap:0.5rem;margin-top:1rem;border-top:1px solid var(--border-color);padding-top:1rem;">
                    <a href="{{ route('vehicles.show', $vehicle->id) }}" class="btn btn-secondary btn-sm" style="flex:1;justify-content:center;">Fiche</a>
                    <a href="{{ route('vehicles.edit', $vehicle->id) }}" class="btn btn-secondary btn-sm" style="flex:1;justify-content:center;color:var(--warning);">Modifier</a>
                    @if($vehicle->statut === 'disponible')
                        <a href="{{ route('reservations.create', ['vehicle_id' => $vehicle->id]) }}" class="btn btn-primary btn-sm" style="flex:1;justify-content:center;">Réserver</a>
                    @else
                        <button class="btn btn-secondary btn-sm" style="flex:1;justify-content:center;opacity:0.4;cursor:not-allowed;" disabled>Réserver</button>
                    @endif
                </div>

                <form action="{{ route('vehicles.destroy', $vehicle->id) }}" method="POST" onsubmit="return confirm('Supprimer ce véhicule ?');" style="margin-top:0.5rem;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" style="width:100%;">Supprimer</button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
@endif
@endsection
