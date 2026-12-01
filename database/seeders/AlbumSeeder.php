<?php

namespace Database\Seeders;

use App\Models\Album;
use App\Models\Penyanyi;
use Illuminate\Database\Seeder;

class AlbumSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Album::factory(50)->recycle(Penyanyi::all())->create();
    }
}