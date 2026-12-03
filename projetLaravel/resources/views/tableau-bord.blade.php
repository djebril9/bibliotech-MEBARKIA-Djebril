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
    </div>
</div>
@endsection
