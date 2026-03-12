<?php

namespace App\Http\Controllers;

use App\Models\Profesor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfesorController extends Controller
{
    public function index()
    {
        $profesores = Profesor::orderBy('apellido')->paginate(10);
        return view('profesores.index', compact('profesores'));
    }

    public function create()
    {
        return view('profesores.create');
    }

    public function store(Request $request)
    {
        $validado = $request->validate([
            'nombre'       => 'required|string|max:100',
            'apellido'     => 'required|string|max:100',
            'documento_ci' => 'required|string|max:20|unique:profesores',
            'telefono'     => 'nullable|string|max:20',
            'correo'       => 'required|email|max:100|unique:profesores',
            'especialidad' => 'required|string|max:100',
            'estado'       => 'required|in:activo,inactivo',
            'imagen'       => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'observaciones'=> 'nullable|string',
        ], [
            'imagen.required' => 'La imagen del profesor es obligatoria.',
            'documento_ci.unique' => 'Ya existe un profesor con ese documento CI.',
            'correo.unique' => 'Ya existe un profesor con ese correo.',
        ]);

        if ($request->hasFile('imagen')) {
            $validado['imagen'] = $request->file('imagen')->store('profesores', 'public');
        }

        Profesor::create($validado);

        return redirect()->route('profesores.index')
            ->with('success', 'Profesor registrado correctamente.');
    }

    public function show(Profesor $profesor)
    {
        $profesor->load('cursos');
        return view('profesores.show', compact('profesor'));
    }

    public function edit(Profesor $profesor)
    {
        return view('profesores.edit', compact('profesor'));
    }

    public function update(Request $request, Profesor $profesor)
    {
        $validado = $request->validate([
            'nombre'       => 'required|string|max:100',
            'apellido'     => 'required|string|max:100',
            'documento_ci' => 'required|string|max:20|unique:profesores,documento_ci,' . $profesor->id,
            'telefono'     => 'nullable|string|max:20',
            'correo'       => 'required|email|max:100|unique:profesores,correo,' . $profesor->id,
            'especialidad' => 'required|string|max:100',
            'estado'       => 'required|in:activo,inactivo',
            'imagen'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'observaciones'=> 'nullable|string',
        ]);

        if ($request->hasFile('imagen')) {
            // Eliminar imagen anterior
            if ($profesor->imagen) {
                Storage::disk('public')->delete($profesor->imagen);
            }
            $validado['imagen'] = $request->file('imagen')->store('profesores', 'public');
        }

        $profesor->update($validado);

        return redirect()->route('profesores.index')
            ->with('success', 'Profesor actualizado correctamente.');
    }

    public function destroy(Profesor $profesor)
    {
        if ($profesor->cursos()->count() > 0) {
            return redirect()->route('profesores.index')
                ->with('error', 'No se puede eliminar un profesor que tiene cursos asignados.');
        }

        if ($profesor->imagen) {
            Storage::disk('public')->delete($profesor->imagen);
        }

        $profesor->delete();

        return redirect()->route('profesores.index')
            ->with('success', 'Profesor eliminado correctamente.');
    }

    // Cambiar estado activo/inactivo
    public function cambiarEstado(Profesor $profesor)
    {
        $nuevoEstado = $profesor->estado === 'activo' ? 'inactivo' : 'activo';
        $profesor->update(['estado' => $nuevoEstado]);

        $mensaje = $nuevoEstado === 'activo'
            ? "El profesor {$profesor->nombre_completo} fue activado."
            : "El profesor {$profesor->nombre_completo} fue desactivado.";

        return redirect()->back()->with('success', $mensaje);
    }
}
