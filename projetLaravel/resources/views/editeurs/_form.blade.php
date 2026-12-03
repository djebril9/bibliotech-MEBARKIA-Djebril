@php
    $editing = isset($editeur);
@endphp

<form action="{{ $editing ? route('editeurs.update', $editeur) : route('editeurs.store') }}" method="POST">
    @csrf
    @if($editing) @method('PUT') @endif

    <div class="mb-3">
        <label for="nom" class="form-label">Nom *</label>
        <input id="nom" name="nom" type="text" class="form-control @error('nom') is-invalid @enderror" value="{{ old('nom', $editeur->nom ?? '') }}" required>
        @error('nom')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label for="ville" class="form-label">Ville</label>
        <input id="ville" name="ville" type="text" class="form-control @error('ville') is-invalid @enderror" value="{{ old('ville', $editeur->ville ?? '') }}">
        @error('ville')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label for="site_web" class="form-label">Site web</label>
        <input id="site_web" name="site_web" type="url" class="form-control @error('site_web') is-invalid @enderror" value="{{ old('site_web', $editeur->site_web ?? '') }}" placeholder="https://">
        @error('site_web')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <button type="submit" class="btn btn-primary">{{ $editing ? 'Enregistrer' : 'Créer' }}</button>
    <a href="{{ route('editeurs.index') }}" class="btn btn-secondary">Annuler</a>
</form>
