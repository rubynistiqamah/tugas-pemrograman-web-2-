<?php

namespace Database\Factories;

use App\Models\Penyanyi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Penyanyi>
 */
class PenyanyiFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
{
    return [
        'nama'        => fake()->name(),
        'negara'      => fake()->country(),
        'genre_utama' => fake()->randomElement(['Pop', 'Rock', 'Jazz', 'Hip Hop']),
        'tahun_debut' => fake()->numberBetween(1990, 2022),
        'bio'         => fake()->paragraph(),
    ];
}
}
