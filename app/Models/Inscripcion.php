<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inscripcion extends Model
{
    use HasFactory;

    protected $table = 'inscripciones';

    protected $fillable = [
        'alumno_id',
        'fecha_inscripcion',
        'estado',
        'total_cursos',
        'user_id',
        'observaciones',
    ];

    protected $casts = [
        'fecha_inscripcion' => 'date',
    ];

    // Relacion con alumno
    public function alumno()
    {
        return $this->belongsTo(Alumno::class);
    }

    // Relacion con usuario que registró
    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relacion con los detalles
    public function detalles()
    {
        return $this->hasMany(InscripcionDetalle::class);
    }

    // Actualizar total de cursos inscritos
    public function actualizarTotal(): void
    {
        $this->total_cursos = $this->detalles()->where('estado', 'activo')->count();
        $this->save();
    }
}
