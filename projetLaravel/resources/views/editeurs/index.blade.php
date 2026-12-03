@extends('layouts.app', [
    'title' => 'Éditeurs',
    'breadcrumbs' => [['label' => 'Éditeurs', 'url' => null]],
])

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold mb-0"><i class="fas fa-building text-primary me-2"></i>Éditeurs</h1>
        <a href="{{ route('editeurs.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nouvel éditeur
        </a>
    </div>

    <div class="row">
        @forelse($editeurs as $editeur)
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h2 class="h5 card-title">{{ $editeur->nom }}</h2>
                        @if($editeur->ville)<p class="mb-1"><i class="fas fa-location-dot text-muted me-2"></i>{{ $editeur->ville }}</p>@endif
                        @if($editeur->site_web)<p class="mb-2"><i class="fas fa-globe text-muted me-2"></i><a href="{{ $editeur->site_web }}" target="_blank" rel="noopener">{{ $editeur->site_web }}</a></p>@endif
                        <span class="badge bg-secondary">{{ $editeur->livres_count }} livre(s)</span>
                    </div>
                    <div class="card-footer bg-white d-flex justify-content-between">
                        <a href="{{ route('editeurs.show', $editeur) }}" class="btn btn-sm btn-outline-primary">Voir les livres</a>
                        <a href="{{ route('editeurs.edit', $editeur) }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-pencil"></i></a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12"><div class="alert alert-info">Aucun éditeur enregistré.</div></div>
        @endforelse
    </div>
</div>
@endsection
