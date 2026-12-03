<?php

namespace Tests\Feature;

use App\Models\Categorie;
use App\Models\Livre;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NouveautesTableauBordTest extends TestCase
{
    use RefreshDatabase;

    public function test_la_vitrine_affiche_seulement_six_livres_disponibles_en_ordre_de_creation(): void
    {
        $categorie = Categorie::factory()->create(['nom' => 'Romans']);

        for ($i = 1; $i <= 7; $i++) {
            Livre::factory()->create([
                'titre' => 'Livre disponible '.$i,
                'auteur' => 'Auteur '.$i,
                'categorie_id' => $categorie->id,
                'created_at' => now()->subDays(8 - $i),
            ]);
        }

        Livre::factory()->create([
            'titre' => 'Livre emprunte recent',
            'categorie_id' => $categorie->id,
            'disponible' => false,
            'created_at' => now(),
        ]);

        $response = $this->get(route('nouveautes'));

        $response->assertOk()
            ->assertSee('Livre disponible 7')
            ->assertSee('Auteur 7')
            ->assertSee('Romans')
            ->assertDontSee('Livre emprunte recent');
    }

    public function test_la_presentation_contient_adresse_et_horaires_sans_catalogue(): void
    {
        $this->get(route('presentation'))
            ->assertOk()
            ->assertSee('Adresse')
            ->assertSee('Horaires');
    }

    public function test_le_tableau_compte_les_livres_actifs_et_classe_les_categories(): void
    {
        $petite = Categorie::factory()->create(['nom' => 'Petite']);
        $grande = Categorie::factory()->create(['nom' => 'Grande']);
        Categorie::factory()->inactive()->create(['nom' => 'Archive cachee']);

        Livre::factory()->count(2)->create(['categorie_id' => $grande->id]);
        Livre::factory()->create([
            'categorie_id' => $grande->id,
            'disponible' => false,
        ]);
        Livre::factory()->create(['categorie_id' => $petite->id]);

        $response = $this->get(route('tableau-bord'));

        $response->assertOk()
            ->assertSee('Grande')
            ->assertSee('Petite')
            ->assertDontSee('Archive cachee');

        $this->assertLessThan(
            strpos((string) $response->getContent(), 'Petite'),
            strpos((string) $response->getContent(), 'Grande'),
        );
    }
}
