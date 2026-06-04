@extends('layouts.app')

@section('title', 'Reçu de Règlement')

@section('content')
<div class="header-bar">
    <div class="header-title">
        <h1>Reçu de Règlement #{{ $paiement->id }}</h1>
        <p>Confirmation de transaction financière — LocationMaroc</p>
    </div>
    <div class="header-actions">
        <a href="{{ route('paiements.index') }}" class="btn btn-secondary">Retour à la liste</a>
        <button onclick="window.print()" class="btn btn-primary">
            <svg style="width:16px;height:16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
            Imprimer le Reçu
        </button>
    </div>
</div>

<div style="max-width:700px;margin:0 auto;">
    <div class="details-card" style="border:2px solid var(--primary-light);background:linear-gradient(135deg, rgba(17,24,39,0.9) 0%, rgba(31,41,55,0.7) 100%);">

        <!-- Receipt Header -->
        <div style="display:flex;justify-content:space-between;align-items:flex-start;border-bottom:1px solid var(--border-color);padding-bottom:1.5rem;margin-bottom:1.5rem;">
            <div>
                <div style="font-size:1.5rem;margin-bottom:0.25rem;">🇲🇦</div>
                <h2 style="color:var(--primary);font-weight:800;font-size:1.8rem;margin-bottom:0.15rem;">LocationMaroc</h2>
                <p style="font-size:0.85rem;color:var(--text-secondary);">Reçu de Transaction Financière</p>
            </div>
            <div style="text-align:right;">
                <p style="font-size:0.8rem;text-transform:uppercase;color:var(--text-secondary);">Date d'émission</p>
                <strong style="font-size:1rem;">{{ $paiement->date_paiement ? $paiement->date_paiement->format('d/m/Y H:i') : $paiement->created_at->format('d/m/Y H:i') }}</strong>
                <p style="font-size:0.8rem;color:var(--text-secondary);margin-top:0.25rem;">Réf. Paiement #{{ $paiement->id }}</p>
            </div>
        </div>

        <!-- Parties -->
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;border-bottom:1px solid var(--border-color);padding-bottom:1.5rem;margin-bottom:1.5rem;">
            <div>
                <span class="details-label">Client Facturé</span>
                <strong style="font-size:1.1rem;display:block;margin-top:0.25rem;">
                    {{ $paiement->reservation->client->prenom }} {{ $paiement->reservation->client->nom }}
                </strong>
                <span style="font-size:0.85rem;color:var(--text-secondary);">
                    {{ $paiement->reservation->client->email }}<br>
                    Tél : {{ $paiement->reservation->client->telephone }}
                </span>
            </div>
            <div>
                <span class="details-label">Contrat de Référence</span>
                <strong style="font-size:1.1rem;display:block;margin-top:0.25rem;">
                    Réservation #{{ $paiement->reservation_id }}
                </strong>
                <span style="font-size:0.85rem;color:var(--text-secondary);">
                    {{ $paiement->reservation->vehicle->marque }} {{ $paiement->reservation->vehicle->modele }}<br>
                    Immat : <code>{{ $paiement->reservation->vehicle->immatriculation }}</code>
                </span>
            </div>
        </div>

        <!-- Transaction Summary -->
        <div style="display:flex;flex-direction:column;gap:1rem;">
            <div style="display:flex;justify-content:space-between;align-items:center;">
                <span style="color:var(--text-secondary);">Méthode de Règlement :</span>
                <strong>
                    @if($paiement->methode_paiement === 'carte')
                        Carte Bancaire
                    @elseif($paiement->methode_paiement === 'especes')
                        Espèces
                    @else
                        Virement Bancaire
                    @endif
                </strong>
            </div>

            <div style="display:flex;justify-content:space-between;align-items:center;">
                <span style="color:var(--text-secondary);">Statut du Paiement :</span>
                @if($paiement->statut === 'paye')
                    <span class="badge badge-success">Validé &amp; Payé</span>
                @elseif($paiement->statut === 'en_attente')
                    <span class="badge badge-warning">En Attente</span>
                @else
                    <span class="badge badge-danger">Échoué / Annulé</span>
                @endif
            </div>

            <div style="display:flex;justify-content:space-between;align-items:center;margin-top:1.5rem;padding-top:1.5rem;border-top:2px solid rgba(255,255,255,0.05);">
                <span style="font-size:1.2rem;font-weight:700;">Montant Total Transféré :</span>
                <strong style="font-size:2rem;font-weight:800;color:var(--success);">
                    {{ number_format($paiement->montant, 2, ',', ' ') }} DH
                </strong>
            </div>
        </div>

    </div>
</div>
@endsection
