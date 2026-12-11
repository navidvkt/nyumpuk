<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel ai_recommendations = riwayat rekomendasi AI Study Advisor.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_recommendations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('summary');                 // ringkasan kondisi belajar
            $table->json('priorities')->nullable();  // daftar prioritas (array)
            $table->json('tips')->nullable();        // daftar tips (array)
            $table->string('source')->default('lokal'); // "gemini" atau "lokal"
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_recommendations');
    }
};
