@extends('layouts.app', [
    'title' => 'Tableau du fonds',
    'breadcrumbs' => [['label' => 'Tableau du fonds', 'url' => null]],
])

@section('content')
<div class="container">
    <h1 class="fw-bold mb-4"><i class="fas fa-chart-column text-primary me-2"></i>Tableau de bord du fonds</h1>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-striped align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Catégorie</th>
                        <th class="text-end">Nombre total de livres</th>
                        <th class="text-end">Livres disponibles</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $categorie)
                        <tr>
                            <td>
                                @if($categorie->icone)
                                    <i class="{{ $categorie->icone }} me-2" style="color: {{ $categorie->couleur }}"></i>
                                @endif
                                {{ $categorie->nom }}
                            </td>
                            <td class="text-end fw-semibold">{{ $categorie->livres_count }} livre(s)</td>
                            <td class="text-end"><span class="badge bg-success">{{ $categorie->livres_disponibles_count }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted py-4">Aucune catégorie active.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <h2 class="h4 mt-5 mb-3"><i class="fas fa-building text-primary me-2"></i>Livres par éditeur</h2>
        <div class="card shadow-sm">
            <div class="table-responsive">
                <table class="table table-striped align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Éditeur</th>
                            <th class="text-end">Nombre de livres</th>
                            <th class="text-end">Ville</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($editeurs as $index => $editeur)
                            <tr class="{{ $topEditeurIds->contains($editeur->id) ? 'table-warning' : '' }}">
                                <td>
                                    @if($topEditeurIds->contains($editeur->id))
                                        <span class="badge bg-warning text-dark me-2"><i class="fas fa-trophy"></i> Top {{ $topEditeurIds->search($editeur->id) + 1 }}</span>
                                    @endif
                                    <a href="{{ route('editeurs.show', $editeur) }}" class="fw-semibold">{{ $editeur->nom }}</a>
                                </td>
                                <td class="text-end fw-semibold">{{ $editeur->livres_count }} livre(s)</td>
                                <td class="text-end">{{ $editeur->ville ?: '—' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted py-4">Aucun éditeur enregistré.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
