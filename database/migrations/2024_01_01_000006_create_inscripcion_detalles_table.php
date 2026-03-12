<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inscripcion_detalles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inscripcion_id')->constrained('inscripciones')->onDelete('cascade');
            $table->foreignId('curso_id')->constrained('cursos')->onDelete('cascade');
            $table->foreignId('profesor_id')->nullable()->constrained('profesores')->onDelete('set null');
            $table->enum('estado', ['activo', 'anulado'])->default('activo');
            $table->timestamps();
            // Regla: no puede inscribirse 2 veces al mismo curso en la misma inscripcion
            $table->unique(['inscripcion_id', 'curso_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inscripcion_detalles');
    }
};
