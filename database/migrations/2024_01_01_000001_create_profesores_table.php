<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profesores', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
            $table->string('apellido', 100);
            $table->string('documento_ci', 20)->unique();
            $table->string('telefono', 20)->nullable();
            $table->string('correo', 100)->unique();
            $table->string('especialidad', 100);
            $table->enum('estado', ['activo', 'inactivo'])->default('activo');
            $table->string('imagen')->nullable();
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profesores');
    }
};
