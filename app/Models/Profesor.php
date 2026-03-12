<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profesor extends Model
{
    use HasFactory;

    protected $table = 'profesores';

    protected $fillable = [
        'nombre',
        'apellido',
        'documento_ci',
        'telefono',
        'correo',
        'especialidad',
        'estado',
        'imagen',
        'observaciones',
    ];

    // Relacion M:N con cursos
    public function cursos()
    {
        return $this->belongsToMany(Curso::class, 'curso_profesor');
    }

    // Regla: profesor solo puede estar en maximo 2 cursos activos
    public function puedeAsignarseACurso(): bool
    {
        if ($this->estado !== 'activo') {
            return false;
        }
        return $this->cursos()->count() < 2;
    }

    public function getNombreCompletoAttribute(): string
    {
        return $this->nombre . ' ' . $this->apellido;
    }

    public function inscripcionDetalles()
    {
        return $this->hasMany(InscripcionDetalle::class);
    }
}
