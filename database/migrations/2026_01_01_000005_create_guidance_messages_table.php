<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel guidance_messages = pesan bimbingan dosen -> mahasiswa.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guidance_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dosen_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('mahasiswa_id')->constrained('users')->cascadeOnDelete();
            $table->string('subject')->nullable();
            $table->text('body');
            $table->timestamp('read_at')->nullable(); // diisi saat mahasiswa membuka pesan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guidance_messages');
    }
};
