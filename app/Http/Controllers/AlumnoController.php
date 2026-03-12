<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use Illuminate\Http\Request;

class AlumnoController extends Controller
{
    public function index()
    {
        $alumnos = Alumno::orderBy('nombre_completo')->paginate(10);
        return view('alumnos.index', compact('alumnos'));
    }

    public function create()
    {
        return view('alumnos.create');
    }

    public function store(Request $request)
    {
        $validado = $request->validate([
            'nombre_completo'  => 'required|string|max:200',
            'documento_ci'     => 'required|string|max:20|unique:alumnos',
            'fecha_nacimiento' => 'required|date|before:today',
            'correo'           => 'required|email|max:100|unique:alumnos',
            'telefono'         => 'nullable|string|max:20',
            'estado'           => 'required|in:activo,inactivo',
        ], [
            'documento_ci.unique'   => 'Ya existe un alumno con ese documento CI.',
            'correo.unique'         => 'Ya existe un alumno con ese correo.',
            'fecha_nacimiento.before' => 'La fecha de nacimiento debe ser anterior a hoy.',
        ]);

        Alumno::create($validado);

        return redirect()->route('alumnos.index')
            ->with('success', 'Alumno registrado correctamente.');
    }

    public function show(Alumno $alumno)
    {
        $alumno->load([
            'inscripciones.detalles.curso',
            'inscripciones.detalles.profesor',
        ]);
        return view('alumnos.show', compact('alumno'));
    }

    public function edit(Alumno $alumno)
    {
        return view('alumnos.edit', compact('alumno'));
    }

    public function update(Request $request, Alumno $alumno)
    {
        $validado = $request->validate([
            'nombre_completo'  => 'required|string|max:200',
            'documento_ci'     => 'required|string|max:20|unique:alumnos,documento_ci,' . $alumno->id,
            'fecha_nacimiento' => 'required|date|before:today',
            'correo'           => 'required|email|max:100|unique:alumnos,correo,' . $alumno->id,
            'telefono'         => 'nullable|string|max:20',
            'estado'           => 'required|in:activo,inactivo',
        ]);

        $alumno->update($validado);

        return redirect()->route('alumnos.index')
            ->with('success', 'Alumno actualizado correctamente.');
    }

    public function destroy(Alumno $alumno)
    {
        if ($alumno->inscripciones()->count() > 0) {
            return redirect()->route('alumnos.index')
                ->with('error', 'No se puede eliminar un alumno con inscripciones registradas.');
        }

        $alumno->delete();

        return redirect()->route('alumnos.index')
            ->with('success', 'Alumno eliminado correctamente.');
    }

    // Cambiar estado activo/inactivo
    public function cambiarEstado(Alumno $alumno)
    {
        $nuevoEstado = $alumno->estado === 'activo' ? 'inactivo' : 'activo';
        $alumno->update(['estado' => $nuevoEstado]);

        return redirect()->back()
            ->with('success', "Estado del alumno {$alumno->nombre_completo} actualizado a {$nuevoEstado}.");
    }
}
