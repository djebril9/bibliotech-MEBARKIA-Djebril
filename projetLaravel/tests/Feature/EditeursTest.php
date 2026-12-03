<?php

namespace Tests\Feature;

use App\Models\Editeur;
use App\Models\Livre;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EditeursTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_editeur_affiche_sa_page_ses_coordonnees_et_ses_livres(): void
    {
        $editeur = Editeur::factory()->create([
            'nom' => 'Gallimard',
            'ville' => 'Paris',
            'site_web' => 'https://www.gallimard.fr',
        ]);
        Livre::factory()->create([
            'titre' => 'Le livre Gallimard',
            'editeur_id' => $editeur->id,
        ]);

        $this->get(route('editeurs.show', $editeur))
            ->assertOk()
            ->assertSee('Gallimard')
            ->assertSee('Paris')
            ->assertSee('Le livre Gallimard');
    }

    public function test_la_recherche_trouve_un_livre_via_son_editeur(): void
    {
        $editeur = Editeur::factory()->create(['nom' => 'Éditions du Seuil']);
        Livre::factory()->create(['titre' => 'La Recherche', 'editeur_id' => $editeur->id]);
        Livre::factory()->create(['titre' => 'Autre ouvrage']);

        $this->get(route('livres.search', ['q' => 'Seuil']))
            ->assertOk()
            ->assertSee('La Recherche')
            ->assertDontSee('Autre ouvrage');
    }

    public function test_la_suppression_d_un_editeur_preserve_ses_livres(): void
    {
        $editeur = Editeur::factory()->create();
        $livre = Livre::factory()->create(['editeur_id' => $editeur->id]);

        $this->delete(route('editeurs.destroy', $editeur))->assertRedirect(route('editeurs.index'));

        $this->assertDatabaseMissing('editeurs', ['id' => $editeur->id]);
        $this->assertDatabaseHas('livres', ['id' => $livre->id, 'editeur_id' => null]);
    }

    public function test_le_tableau_affiche_le_nombre_de_livres_par_editeur(): void
    {
        $editeur = Editeur::factory()->create(['nom' => 'Éditeur Vedette']);
        Livre::factory()->count(3)->create(['editeur_id' => $editeur->id]);

        $this->get(route('tableau-bord'))
            ->assertOk()
            ->assertSee('Éditeur Vedette')
            ->assertSee('3 livre(s)')
            ->assertSee('Top');
    }
}
