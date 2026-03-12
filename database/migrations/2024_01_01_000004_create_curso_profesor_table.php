<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabla pivot entre Profesor y Curso.
     * Reglas:
     *   - Un profesor puede dictar máximo 2 cursos.
     *   - Un curso solo tiene UN profesor asignado.
     */
    public function up(): void
    {
        Schema::create('curso_profesor', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profesor_id')->constrained('profesores')->onDelete('cascade');
            $table->foreignId('curso_id')->constrained('cursos')->onDelete('cascade');
            $table->timestamps();
            // Un curso solo puede tener un profesor asignado
            $table->unique('curso_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('curso_profesor');
    }
};
