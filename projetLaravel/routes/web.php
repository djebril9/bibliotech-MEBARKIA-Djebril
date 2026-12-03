<?php

use App\Http\Controllers\AccueilController;
use App\Http\Controllers\EditeurController;
use App\Http\Controllers\LivreController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes web de BiblioTech
|--------------------------------------------------------------------------
| Chaque ligne associe une URL (et un verbe HTTP) à une action.
| ->name('…') donne un nom à la route : dans les vues on écrit
| route('livres.index') plutôt que '/livres' — si l'URL change, rien ne casse.
*/

// Accueil
Route::get('/', [AccueilController::class, 'index'])->name('home');

// Page statique : pas besoin de contrôleur
Route::view('/about', 'presentation')->name('about');
Route::view('/presentation', 'presentation')->name('presentation');
Route::view('/mediatheque', 'presentation')->name('mediatheque.presentation');
Route::view('/contact', 'presentation')->name('contact');

// Catalogue public
Route::get('/livres', [LivreController::class, 'index'])->name('livres.index');
Route::resource('editeurs', EditeurController::class)
    ->parameters(['editeurs' => 'editeur'])
    ->except(['destroy']);
Route::delete('/editeurs/{editeur}', [EditeurController::class, 'destroy'])->name('editeurs.destroy');
Route::get('/livre/{id}', [LivreController::class, 'show'])->whereNumber('id')->name('livres.show');
Route::get('/recherche', [LivreController::class, 'search'])->name('livres.search');
Route::get('/nouveautes', [LivreController::class, 'nouveautes'])->name('nouveautes');
Route::get('/nouveautes/liste', [LivreController::class, 'nouveautes'])->name('nouveautes.index');
Route::get('/nouveautes/livres', [LivreController::class, 'nouveautes'])->name('livres.nouveautes');

// Tableau public du fonds
Route::get('/tableau-bord', [AccueilController::class, 'tableauBord'])->name('tableau-bord');
Route::get('/dashboard', [AccueilController::class, 'tableauBord'])->name('dashboard');
Route::get('/fonds/dashboard', [AccueilController::class, 'tableauBord'])->name('fonds.dashboard');

// Démonstration : paramètre optionnel dans l'URL (séance 1)
Route::get('/demo/hello/{nom?}', function (string $nom = 'Étudiant') {
    return view('demo.hello', ['nom' => $nom]);
})->name('demo.hello');
