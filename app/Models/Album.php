<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'penyanyi_id', 'judul', 'tahun_rilis', 'label',
    'jumlah_track', 'tipe', 'durasi_total', 'deskripsi',
])]
class Album extends Model
{
    /** @use HasFactory<\Database\Factories\AlbumFactory> */
    use HasFactory;

    public function penyanyi(): BelongsTo
    {
        return $this->belongsTo(Penyanyi::class);
    }
}
