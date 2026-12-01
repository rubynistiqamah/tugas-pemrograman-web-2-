<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama', 'negara', 'genre_utama', 'tahun_debut', 'bio'])]
class Penyanyi extends Model
{
    /** @use HasFactory<\Database\Factories\PenyanyiFactory> */
    use HasFactory;

    public function albums(): HasMany
    {
        return $this->hasMany(Album::class);
    }
}