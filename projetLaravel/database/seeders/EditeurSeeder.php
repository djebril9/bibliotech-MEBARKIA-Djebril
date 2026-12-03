<?php

namespace Database\Seeders;

use App\Models\Editeur;
use Illuminate\Database\Seeder;

class EditeurSeeder extends Seeder
{
    public function run(): void
    {
        $editeurs = [
            ['Gallimard', 'Paris', 'https://www.gallimard.fr'],
            ['Le Livre de Poche', 'Paris', 'https://www.livredepoche.com'],
            ['J\'ai Lu', 'Paris', 'https://www.jailu.com'],
            ['Denoël', 'Paris', 'https://www.denoel.fr'],
            ['Flammarion', 'Paris', 'https://editions.flammarion.com'],
            ['Hachette', 'Vanves', 'https://www.hachette.fr'],
            ['Pocket', 'Paris', 'https://www.lisez.com'],
            ['Albin Michel', 'Paris', 'https://www.albin-michel.fr'],
        ];

        foreach ($editeurs as [$nom, $ville, $siteWeb]) {
            Editeur::updateOrCreate(
                ['nom' => $nom],
                ['ville' => $ville, 'site_web' => $siteWeb]
            );
        }
    }
}
