@extends('layouts.app')

@section('title', 'Ajouter Véhicule')

@section('content')
<div class="header-bar">
    <div class="header-title">
        <h1>Nouveau Véhicule</h1>
        <p>Enregistrer un nouveau véhicule dans le parc LocationMaroc</p>
    </div>
    <div class="header-actions">
        <a href="{{ route('vehicles.index') }}" class="btn btn-secondary">Retour au parc</a>
    </div>
</div>

<div class="section-panel" style="max-width: 860px;">
    <form action="{{ route('vehicles.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Photo Upload Section -->
        <div style="margin-bottom:2rem;">
            <label style="font-size:0.9rem;font-weight:500;color:var(--text-secondary);display:block;margin-bottom:0.75rem;">Photo du Véhicule</label>
            <div class="photo-upload-area" id="photo-upload-area" onclick="document.getElementById('photo').click()">
                <div id="photo-preview-container" style="display:none;">
                    <img id="photo-preview" src="" alt="Aperçu" style="max-height:220px;max-width:100%;border-radius:12px;object-fit:cover;">
                </div>
                <div id="photo-placeholder">
                    <svg style="width:48px;height:48px;color:var(--text-muted);margin-bottom:1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <p style="color:var(--text-muted);font-size:0.9rem;margin-bottom:0.25rem;">Cliquez pour ajouter une photo</p>
                    <p style="color:var(--text-muted);font-size:0.8rem;">JPG, PNG ou WebP — max 5 Mo</p>
                </div>
            </div>
            <input type="file" name="photo" id="photo" accept="image/jpeg,image/jpg,image/png,image/webp" style="display:none;" onchange="previewPhoto(this)">
            @error('photo')
                <span class="invalid-feedback" style="display:block;margin-top:0.5rem;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label for="marque">Marque</label>
                <input type="text" name="marque" id="marque" class="form-control" placeholder="Dacia" value="{{ old('marque') }}" required>
                @error('marque')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="modele">Modèle</label>
                <input type="text" name="modele" id="modele" class="form-control" placeholder="Sandero Stepway" value="{{ old('modele') }}" required>
                @error('modele')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="immatriculation">Immatriculation</label>
                <input type="text" name="immatriculation" id="immatriculation" class="form-control" placeholder="12345-A-6" value="{{ old('immatriculation') }}" required>
                @error('immatriculation')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="statut">Statut Initial</label>
                <select name="statut" id="statut" class="form-control" required>
                    <option value="disponible" {{ old('statut') == 'disponible' ? 'selected' : '' }}>✓ Disponible</option>
                    <option value="loue" {{ old('statut') == 'loue' ? 'selected' : '' }}>🔑 Loué</option>
                    <option value="maintenance" {{ old('statut') == 'maintenance' ? 'selected' : '' }}>⚙ En Maintenance</option>
                </select>
                @error('statut')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="categorie_id">Catégorie</label>
                <select name="categorie_id" id="categorie_id" class="form-control" required>
                    <option value="">Sélectionnez une catégorie</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('categorie_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->nom }} — {{ number_format($cat->prix_journalier, 0) }} DH/jour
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
                    <option value="">Sélectionnez une agence</option>
                    @foreach($agences as $ag)
                        <option value="{{ $ag->id }}" {{ old('agence_id') == $ag->id ? 'selected' : '' }}>
                            {{ $ag->nom }} — {{ $ag->ville }}
                        </option>
                    @endforeach
                </select>
                @error('agence_id')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div style="display:flex;justify-content:flex-end;gap:1rem;margin-top:2rem;">
            <button type="reset" class="btn btn-secondary" onclick="resetPhotoPreview()">Réinitialiser</button>
            <button type="submit" class="btn btn-primary">Enregistrer le Véhicule</button>
        </div>
    </form>
</div>

<script>
function previewPhoto(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('photo-preview').src = e.target.result;
            document.getElementById('photo-preview-container').style.display = 'block';
            document.getElementById('photo-placeholder').style.display = 'none';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function resetPhotoPreview() {
    document.getElementById('photo-preview-container').style.display = 'none';
    document.getElementById('photo-placeholder').style.display = 'block';
    document.getElementById('photo').value = '';
}

// Drag and drop support
const uploadArea = document.getElementById('photo-upload-area');
uploadArea.addEventListener('dragover', (e) => {
    e.preventDefault();
    uploadArea.style.borderColor = 'var(--primary)';
    uploadArea.style.background = 'rgba(99,102,241,0.08)';
});
uploadArea.addEventListener('dragleave', () => {
    uploadArea.style.borderColor = '';
    uploadArea.style.background = '';
});
uploadArea.addEventListener('drop', (e) => {
    e.preventDefault();
    uploadArea.style.borderColor = '';
    uploadArea.style.background = '';
    const fileInput = document.getElementById('photo');
    fileInput.files = e.dataTransfer.files;
    previewPhoto(fileInput);
});
</script>
@endsection
