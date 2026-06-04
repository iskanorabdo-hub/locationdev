<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LocationMaroc — Location de Véhicules au Maroc</title>
    <meta name="description" content="Plateforme de gestion de location de véhicules au Maroc. Réservez votre voiture à Casablanca, Marrakech, Rabat ou Tanger facilement.">
    @vite(['resources/css/app.css'])
</head>
<body style="display:block;">
    <div class="welcome-hero">
        <div style="font-size:2rem;margin-bottom:0.5rem;">🇲🇦</div>
        <div class="welcome-logo">LocationMaroc</div>
        <p class="welcome-tagline">
            Gérez votre parc automobile à travers tout le Maroc. Administrez vos agences à Casablanca, Marrakech, Rabat et Tanger, enregistrez vos clients, créez des contrats de location et suivez vos règlements en dirhams.
        </p>

        <div style="display:flex;gap:1.5rem;justify-content:center;flex-wrap:wrap;margin-top:2rem;">
            <a href="{{ route('dashboard') }}" class="btn btn-primary" style="padding:1rem 2rem;font-size:1.05rem;">
                Accéder au Tableau de Bord
            </a>
            <a href="{{ route('reservations.create') }}" class="btn btn-secondary" style="padding:1rem 2rem;font-size:1.05rem;">
                Nouvelle Réservation
            </a>
        </div>

        <!-- Chiffres clés -->
        <div style="margin-top:4rem;width:100%;max-width:900px;display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:1.5rem;">
            <div style="padding:1.5rem;background:var(--bg-card);border:1px solid var(--border-color);border-radius:16px;text-align:center;">
                <div style="font-size:2rem;font-weight:800;color:var(--primary);margin-bottom:0.25rem;">4</div>
                <div style="font-size:0.9rem;color:var(--text-secondary);">Agences au Maroc</div>
            </div>
            <div style="padding:1.5rem;background:var(--bg-card);border:1px solid var(--border-color);border-radius:16px;text-align:center;">
                <div style="font-size:2rem;font-weight:800;color:var(--success);margin-bottom:0.25rem;">7</div>
                <div style="font-size:0.9rem;color:var(--text-secondary);">Véhicules Disponibles</div>
            </div>
            <div style="padding:1.5rem;background:var(--bg-card);border:1px solid var(--border-color);border-radius:16px;text-align:center;">
                <div style="font-size:2rem;font-weight:800;color:var(--warning);margin-bottom:0.25rem;">200 DH</div>
                <div style="font-size:0.9rem;color:var(--text-secondary);">Tarif à partir de / jour</div>
            </div>
            <div style="padding:1.5rem;background:var(--bg-card);border:1px solid var(--border-color);border-radius:16px;text-align:center;">
                <div style="font-size:2rem;font-weight:800;color:#a78bfa;margin-bottom:0.25rem;">4</div>
                <div style="font-size:0.9rem;color:var(--text-secondary);">Catégories de Véhicules</div>
            </div>
        </div>

        <!-- Fonctionnalités -->
        <div style="margin-top:3rem;width:100%;max-width:900px;" class="section-panel">
            <h3 style="margin-bottom:1.5rem;text-align:center;font-size:1.25rem;">🚗 Fonctionnalités Clés</h3>
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:1.5rem;">
                <div style="padding:1.25rem;border:1px solid var(--border-color);border-radius:12px;">
                    <h4 style="color:var(--primary);margin-bottom:0.5rem;">📋 Gestion du Parc</h4>
                    <p style="color:var(--text-secondary);font-size:0.9rem;">Contrôlez la disponibilité de votre flotte à travers vos agences marocaines en temps réel.</p>
                </div>
                <div style="padding:1.25rem;border:1px solid var(--border-color);border-radius:12px;">
                    <h4 style="color:var(--success);margin-bottom:0.5rem;">💰 Tarification en Dirhams</h4>
                    <p style="color:var(--text-secondary);font-size:0.9rem;">Calcul automatique du prix total de location en MAD selon la catégorie du véhicule et la durée.</p>
                </div>
                <div style="padding:1.25rem;border:1px solid var(--border-color);border-radius:12px;">
                    <h4 style="color:var(--warning);margin-bottom:0.5rem;">🏙️ Multi-Villes</h4>
                    <p style="color:var(--text-secondary);font-size:0.9rem;">Gérez des contrats de départ et retour dans différentes villes : Casablanca, Marrakech, Rabat, Tanger.</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
