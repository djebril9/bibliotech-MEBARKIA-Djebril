<?php

namespace Database\Factories;

use App\Models\Editeur;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Editeur>
 */
class EditeurFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nom' => rtrim($this->faker->unique()->company(), '.'),
            'ville' => $this->faker->city(),
            'site_web' => $this->faker->optional()->url(),
        ];
    }
}
