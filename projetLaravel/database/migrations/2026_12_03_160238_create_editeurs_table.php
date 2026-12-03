<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('editeurs', function (Blueprint $table) {
            $table->id();
            $table->string('nom')->unique();
            $table->string('ville')->nullable();
            $table->string('site_web')->nullable();
            $table->timestamps();
        });

        Schema::table('livres', function (Blueprint $table) {
            $table->foreignId('editeur_id')
                ->nullable()
                ->after('categorie_id')
                ->constrained('editeurs')
                ->nullOnDelete();
        });

        if (! Schema::hasColumn('livres', 'editeur')) {
            return;
        }

        $editeurs = [];

        foreach (DB::table('livres')->select('id', 'editeur')->get() as $livre) {
            $nom = $this->canonicalName((string) $livre->editeur);

            if ($nom === '') {
                continue;
            }

            if (! isset($editeurs[$nom])) {
                $editeurs[$nom] = DB::table('editeurs')->insertGetId([
                    'nom' => $nom,
                    'ville' => null,
                    'site_web' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('livres')->where('id', $livre->id)->update([
                'editeur_id' => $editeurs[$nom],
            ]);
        }

        Schema::table('livres', function (Blueprint $table) {
            $table->dropColumn('editeur');
        });
    }

    public function down(): void
    {
        $nomsLivres = [];

        foreach (DB::table('livres')->get(['id', 'editeur_id']) as $livre) {
            $nomsLivres[$livre->id] = DB::table('editeurs')->where('id', $livre->editeur_id)->value('nom');
        }

        Schema::table('livres', function (Blueprint $table) {
            $table->dropConstrainedForeignId('editeur_id');
            $table->string('editeur')->nullable();
        });

        foreach ($nomsLivres as $livreId => $nom) {
            DB::table('livres')->where('id', $livreId)->update(['editeur' => $nom]);
        }

        Schema::dropIfExists('editeurs');
    }

    private function canonicalName(string $nom): string
    {
        $nom = trim($nom);
        $nom = preg_replace('/^(editeur|editions?|ed\.?|editorial|editis)\s*[:.-]*\s*/iu', '', $nom) ?? $nom;
        $nom = preg_replace('/\s+/u', ' ', trim($nom)) ?? trim($nom);

        return mb_convert_case($nom, MB_CASE_TITLE, 'UTF-8');
    }
};
