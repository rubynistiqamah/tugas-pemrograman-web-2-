<?php

namespace Database\Factories;

use App\Models\Album;
use App\Models\Penyanyi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Album>
 */
class AlbumFactory extends Factory
{
    public function definition(): array
    {
        return [
            'penyanyi_id'  => Penyanyi::factory(),
            'judul'        => fake()->words(3, true),
            'tahun_rilis'  => fake()->numberBetween(2000, 2026),
            'label'        => fake()->company(),
            'jumlah_track' => fake()->numberBetween(1, 15),
            'tipe'         => fake()->randomElement(['Album', 'EP', 'Single']),
            'durasi_total' => fake()->numberBetween(5, 75),
            'deskripsi'    => fake()->sentence(10),
        ];
    }
}