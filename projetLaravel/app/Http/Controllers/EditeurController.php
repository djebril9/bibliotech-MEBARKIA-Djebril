<?php

namespace App\Http\Controllers;

use App\Models\Editeur;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EditeurController extends Controller
{
    public function index(): View
    {
        $editeurs = Editeur::withCount('livres')
            ->orderBy('nom')
            ->get();

        return view('editeurs.index', ['editeurs' => $editeurs]);
    }

    public function create(): View
    {
        return view('editeurs.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nom' => ['required', 'string', 'max:255', 'unique:editeurs,nom'],
            'ville' => ['nullable', 'string', 'max:255'],
            'site_web' => ['nullable', 'url', 'max:255'],
        ]);

        $editeur = Editeur::create($data);

        return redirect()->route('editeurs.show', $editeur)
            ->with('success', 'Éditeur créé avec succès.');
    }

    public function show(Editeur $editeur): View
    {
        $editeur->load(['livres' => fn ($query) => $query->with('categorie')->orderBy('titre')]);

        return view('editeurs.show', ['editeur' => $editeur]);
    }

    public function edit(Editeur $editeur): View
    {
        return view('editeurs.edit', ['editeur' => $editeur]);
    }

    public function update(Request $request, Editeur $editeur): RedirectResponse
    {
        $data = $request->validate([
            'nom' => ['required', 'string', 'max:255', 'unique:editeurs,nom,'.$editeur->id],
            'ville' => ['nullable', 'string', 'max:255'],
            'site_web' => ['nullable', 'url', 'max:255'],
        ]);

        $editeur->update($data);

        return redirect()->route('editeurs.show', $editeur)
            ->with('success', 'Éditeur modifié avec succès.');
    }

    public function destroy(Editeur $editeur): RedirectResponse
    {
        $editeur->delete();

        return redirect()->route('editeurs.index')
            ->with('success', 'Éditeur supprimé. Ses livres restent présents dans le catalogue.');
    }
}
