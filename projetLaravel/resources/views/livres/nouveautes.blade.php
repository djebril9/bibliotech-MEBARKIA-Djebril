@extends('layouts.app', [
    'title' => 'Nouveautés',
    'breadcrumbs' => [['label' => 'Nouveautés', 'url' => null]],
])

@section('content')
<div class="container">
    <div class="mb-4">
        <h1 class="fw-bold mb-1"><i class="fas fa-star text-warning me-2"></i>Les nouveautés</h1>
        <p class="text-muted mb-0">Les six derniers ouvrages disponibles entrés au catalogue.</p>
    </div>

    <div class="row">
        @forelse($livres as $livre)
            <div class="col-md-6 col-lg-4 mb-4">
                <x-livre-card :livre="$livre" />
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center">Aucune nouveauté disponible pour le moment.</div>
            </div>
        @endforelse
    </div>
</div>
@endsection
