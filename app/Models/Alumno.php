<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alumno extends Model
{
    use HasFactory;

    protected $table = 'alumnos';

    protected $fillable = [
        'nombre_completo',
        'documento_ci',
        'fecha_nacimiento',
        'correo',
        'telefono',
        'estado',
    ];

    protected $casts = [
        'fecha_nacimiento' => 'date',
    ];

    // Relacion con inscripciones
    public function inscripciones()
    {
        return $this->hasMany(Inscripcion::class);
    }

    // Regla: solo alumnos activos pueden inscribirse
    public function puedeInscribirse(): bool
    {
        return $this->estado === 'activo';
    }

    // Verificar si ya está inscripto en un curso específico
    public function estaInscriptoEnCurso(int $cursoId): bool
    {
        return InscripcionDetalle::whereHas('inscripcion', function ($q) {
                $q->where('alumno_id', $this->id)
                  ->whereIn('estado', ['registrada', 'confirmada']);
            })
            ->where('curso_id', $cursoId)
            ->where('estado', 'activo')
            ->exists();
    }
}
