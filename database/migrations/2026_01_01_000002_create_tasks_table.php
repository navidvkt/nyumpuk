<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel tasks = kartu tugas di papan Kanban.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();       // pemilik tugas (mahasiswa)
            $table->foreignId('course_id')->nullable()->constrained()->nullOnDelete(); // mata kuliah
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('difficulty')->default('sedang'); // mudah / sedang / sulit
            $table->string('status')->default('todo');       // todo / in_progress / done
            $table->date('due_date')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->unsignedInteger('position')->default(0);  // urutan dalam kolom
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
