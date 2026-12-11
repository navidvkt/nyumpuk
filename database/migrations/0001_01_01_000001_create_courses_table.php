<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Membuat tabel courses (data master mata kuliah).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            // Boleh kosong (null) untuk mata kuliah umum lintas prodi.
            $table->foreignId('program_study_id')->nullable()->constrained()->nullOnDelete();
            $table->string('code')->unique();   // mis. "IF102"
            $table->string('name');             // mis. "Basis Data"
            $table->unsignedTinyInteger('credits')->default(2); // jumlah SKS
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
