<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use App\Models\Editeur;
use App\Models\Livre;
use Illuminate\View\View;

class AccueilController extends Controller
{
    /**
     * Tableau public du fonds par catégorie active.
     */
    public function tableauBord(): View
    {
        $editeurs = Editeur::withCount('livres')
            ->orderByDesc('livres_count')
            ->orderBy('nom')
            ->get();

        $topEditeurIds = $editeurs->take(5)->pluck('id');

        $categories = Categorie::actives()
            ->withCount([
                'livres',
                'livres as livres_disponibles_count' => fn ($query) => $query->where('disponible', true),
            ])
            ->orderByDesc('livres_count')
            ->orderBy('nom')
            ->get();

        return view('tableau-bord', [
            'categories' => $categories,
            'editeurs' => $editeurs,
            'topEditeurIds' => $topEditeurIds,
        ]);
    }

    /**
     * Page d'accueil : quelques chiffres et trois livres mis en avant.
     */
    public function index(): View
    {
        $stats = [
            'totalLivres' => Livre::count(),
            'livresDisponibles' => Livre::disponible()->count(),
            'totalCategories' => Categorie::actives()->count(),
        ];

        $livresEnVedette = Livre::with('categorie')
            ->disponible()
            ->latest()
            ->take(3)
            ->get();

        return view('welcome', [
            'stats' => $stats,
            'livresEnVedette' => $livresEnVedette,
        ]);
    }
}
