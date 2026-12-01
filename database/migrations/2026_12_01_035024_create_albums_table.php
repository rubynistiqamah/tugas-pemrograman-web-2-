<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
{
    Schema::create('albums', function (Blueprint $table) {
        $table->id();
        $table->foreignId('penyanyi_id')->constrained()->cascadeOnDelete();
        $table->string('judul');
        $table->unsignedSmallInteger('tahun_rilis');
        $table->string('label');
        $table->unsignedSmallInteger('jumlah_track');
        $table->string('tipe');                 // Album / EP / Single
        $table->unsignedSmallInteger('durasi_total'); // dalam menit
        $table->text('deskripsi')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('albums');
    }
};
