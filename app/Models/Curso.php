<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Curso extends Model
{
    use HasFactory;

    protected $table = 'cursos';

    protected $fillable = [
        'nombre',
        'descripcion',
        'duracion_horas',
        'duracion_minutos',
        'cupo_maximo',
        'estado',
    ];

    // Relacion M:N con profesores
    public function profesores()
    {
        return $this->belongsToMany(Profesor::class, 'curso_profesor');
    }

    // Relacion con detalles de inscripcion
    public function inscripcionDetalles()
    {
        return $this->hasMany(InscripcionDetalle::class);
    }

    // Contar alumnos activamente inscritos
    public function alumnosInscritos(): int
    {
        return $this->inscripcionDetalles()
            ->where('estado', 'activo')
            ->whereHas('inscripcion', function ($q) {
                $q->whereIn('estado', ['registrada', 'confirmada']);
            })
            ->count();
    }

    // Verificar si hay cupos disponibles
    public function tieneCuposDisponibles(): bool
    {
        return $this->alumnosInscritos() < $this->cupo_maximo;
    }

    // Cupos restantes
    public function cuposRestantes(): int
    {
        $restantes = $this->cupo_maximo - $this->alumnosInscritos();
        return max(0, $restantes);
    }

    // Porcentaje de ocupacion
    public function porcentajeOcupacion(): int
    {
        if ($this->cupo_maximo === 0) return 0;
        return (int)(($this->alumnosInscritos() / $this->cupo_maximo) * 100);
    }

    // Obtener el primer profesor asignado
    public function profesorPrincipal()
    {
        return $this->profesores()->first();
    }

    public function getDuracionFormateadaAttribute(): string
    {
        return $this->duracion_horas . 'h ' . $this->duracion_minutos . 'min';
    }
}
