<?php

namespace Database\Seeders;

use App\Models\Penyanyi;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PenyanyiSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Penyanyi::factory(15)->create();
    }
}