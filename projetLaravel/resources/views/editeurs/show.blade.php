@extends('layouts.app', [
    'title' => $editeur->nom,
    'breadcrumbs' => [
        ['label' => 'Éditeurs', 'url' => route('editeurs.index')],
        ['label' => $editeur->nom, 'url' => null],
    ],
])

@section('content')
<div class="container">
    <div class="card mb-4">
        <div class="card-body d-flex flex-wrap justify-content-between gap-3">
            <div>
                <h1 class="h2 mb-2">{{ $editeur->nom }}</h1>
                @if($editeur->ville)<p class="mb-1"><i class="fas fa-location-dot text-muted me-2"></i>{{ $editeur->ville }}</p>@endif
                @if($editeur->site_web)<p class="mb-0"><i class="fas fa-globe text-muted me-2"></i><a href="{{ $editeur->site_web }}" target="_blank" rel="noopener">{{ $editeur->site_web }}</a></p>@endif
            </div>
            <div class="d-flex align-items-start gap-2">
                <a href="{{ route('editeurs.edit', $editeur) }}" class="btn btn-outline-primary"><i class="fas fa-pencil"></i> Modifier</a>
                <form action="{{ route('editeurs.destroy', $editeur) }}" method="POST" onsubmit="return confirm('Supprimer cet éditeur ? Les livres seront conservés.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger"><i class="fas fa-trash"></i> Supprimer</button>
                </form>
            </div>
        </div>
    </div>

    <h2 class="h4 mb-3">{{ $editeur->livres->count() }} livre(s) publié(s)</h2>
    <div class="row">
        @forelse($editeur->livres as $livre)
            <div class="col-md-6 col-lg-4 mb-4"><x-livre-card :livre="$livre" /></div>
        @empty
            <div class="col-12"><div class="alert alert-info">Cet éditeur ne possède aucun livre pour le moment.</div></div>
        @endforelse
    </div>
</div>
@endsection
