<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InscripcionDetalle extends Model
{
    use HasFactory;

    protected $table = 'inscripcion_detalles';

    protected $fillable = [
        'inscripcion_id',
        'curso_id',
        'profesor_id',
        'estado',
    ];

    // Relacion con la inscripcion cabecera
    public function inscripcion()
    {
        return $this->belongsTo(Inscripcion::class);
    }

    // Relacion con el curso
    public function curso()
    {
        return $this->belongsTo(Curso::class);
    }

    // Relacion con el profesor del curso
    public function profesor()
    {
        return $this->belongsTo(Profesor::class);
    }
}
