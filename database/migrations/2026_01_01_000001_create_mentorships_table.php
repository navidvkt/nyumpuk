<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel mentorships = penghubung dosen wali <-> mahasiswa bimbingan.
 * Ini tabel perantara (pivot) untuk relasi many-to-many.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mentorships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dosen_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('mahasiswa_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();

            // Satu dosen tidak boleh punya baris ganda untuk mahasiswa yang sama.
            $table->unique(['dosen_id', 'mahasiswa_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mentorships');
    }
};
