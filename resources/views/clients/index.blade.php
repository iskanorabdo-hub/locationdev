@extends('layouts.app')

@section('title', 'Gestion des Clients')

@section('content')
<div class="header-bar">
    <div class="header-title">
        <h1>Clients</h1>
        <p>Gestion et liste des clients enregistrés</p>
    </div>
    <div class="header-actions">
        <a href="{{ route('clients.create') }}" class="btn btn-primary">
            <svg style="width:16px;height:16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Ajouter un Client
        </a>
    </div>
</div>

<div class="section-panel">
    <div class="table-wrapper">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Nom Complet</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th>Permis de Conduire</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($clients as $client)
                    <tr>
                        <td>
                            <strong>{{ $client->prenom }} {{ $client->nom }}</strong>
                        </td>
                        <td>{{ $client->email }}</td>
                        <td>{{ $client->telephone }}</td>
                        <td><code style="background:rgba(255,255,255,0.05);padding:0.25rem 0.5rem;border-radius:4px;">{{ $client->permis_conduire }}</code></td>
                        <td style="text-align: right;">
                            <div style="display:inline-flex;gap:0.5rem;">
                                <a href="{{ route('clients.show', $client->id) }}" class="btn btn-secondary btn-sm">Détails</a>
                                <a href="{{ route('clients.edit', $client->id) }}" class="btn btn-secondary btn-sm" style="color:var(--warning);">Modifier</a>
                                <form action="{{ route('clients.destroy', $client->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce client ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center;color:var(--text-muted);padding:2rem;">Aucun client enregistré pour le moment.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
