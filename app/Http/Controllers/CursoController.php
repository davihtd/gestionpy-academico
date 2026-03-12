<?php

namespace App\Http\Controllers;

use App\Models\Curso;
use App\Models\Profesor;
use Illuminate\Http\Request;

class CursoController extends Controller
{
    public function index()
    {
        $cursos = Curso::with('profesores')->paginate(10);
        return view('cursos.index', compact('cursos'));
    }

    public function create()
    {
        $profesores = Profesor::where('estado', 'activo')->orderBy('apellido')->get();
        return view('cursos.create', compact('profesores'));
    }

    public function store(Request $request)
    {
        $validado = $request->validate([
            'nombre'           => 'required|string|max:150',
            'descripcion'      => 'nullable|string',
            'duracion_horas'   => 'required|integer|min:0',
            'duracion_minutos' => 'required|integer|min:0|max:59',
            'cupo_maximo'      => 'required|integer|min:1|max:200',
            'estado'           => 'required|in:disponible,cerrado,cancelado',
            'profesor_ids'     => 'nullable|array|max:2',
            'profesor_ids.*'   => 'exists:profesores,id',
        ], [
            'profesor_ids.max' => 'Un curso puede tener máximo 2 profesores asignados.',
        ]);

        // Validar que los profesores estén activos y no tengan 2 cursos ya asignados
        if (!empty($validado['profesor_ids'])) {
            foreach ($validado['profesor_ids'] as $profesorId) {
                $profesor = Profesor::findOrFail($profesorId);
                if ($profesor->estado !== 'activo') {
                    return back()->withErrors([
                        'profesor_ids' => "El profesor {$profesor->nombre_completo} no está activo."
                    ])->withInput();
                }
                if (!$profesor->puedeAsignarseACurso()) {
                    return back()->withErrors([
                        'profesor_ids' => "El profesor {$profesor->nombre_completo} ya tiene 2 cursos asignados (máximo permitido)."
                    ])->withInput();
                }
            }
        }

        $curso = Curso::create([
            'nombre'           => $validado['nombre'],
            'descripcion'      => $validado['descripcion'] ?? null,
            'duracion_horas'   => $validado['duracion_horas'],
            'duracion_minutos' => $validado['duracion_minutos'],
            'cupo_maximo'      => $validado['cupo_maximo'],
            'estado'           => $validado['estado'],
        ]);

        if (!empty($validado['profesor_ids'])) {
            $curso->profesores()->sync($validado['profesor_ids']);
        }

        return redirect()->route('cursos.index')
            ->with('success', 'Curso creado correctamente.');
    }

    public function show(Curso $curso)
    {
        $curso->load('profesores');
        $inscritos = $curso->alumnosInscritos();
        $cuposRestantes = $curso->cuposRestantes();
        return view('cursos.show', compact('curso', 'inscritos', 'cuposRestantes'));
    }

    public function edit(Curso $curso)
    {
        $profesores = Profesor::where('estado', 'activo')->orderBy('apellido')->get();
        $profesoresAsignados = $curso->profesores->pluck('id')->toArray();
        return view('cursos.edit', compact('curso', 'profesores', 'profesoresAsignados'));
    }

    public function update(Request $request, Curso $curso)
    {
        $validado = $request->validate([
            'nombre'           => 'required|string|max:150',
            'descripcion'      => 'nullable|string',
            'duracion_horas'   => 'required|integer|min:0',
            'duracion_minutos' => 'required|integer|min:0|max:59',
            'cupo_maximo'      => 'required|integer|min:1|max:200',
            'estado'           => 'required|in:disponible,cerrado,cancelado',
            'profesor_ids'     => 'nullable|array|max:2',
            'profesor_ids.*'   => 'exists:profesores,id',
        ]);

        // Validar que el nuevo cupo no sea menor a los ya inscritos
        $inscritos = $curso->alumnosInscritos();
        if ($validado['cupo_maximo'] < $inscritos) {
            return back()->withErrors([
                'cupo_maximo' => "No puede reducir el cupo a {$validado['cupo_maximo']} porque ya hay {$inscritos} alumnos inscritos."
            ])->withInput();
        }

        // Validar profesores activos con espacio
        if (!empty($validado['profesor_ids'])) {
            foreach ($validado['profesor_ids'] as $profesorId) {
                $profesor = Profesor::findOrFail($profesorId);
                if ($profesor->estado !== 'activo') {
                    return back()->withErrors([
                        'profesor_ids' => "El profesor {$profesor->nombre_completo} no está activo."
                    ])->withInput();
                }
                $cursosActuales = $profesor->cursos->pluck('id')->toArray();
                $cursosActualesSinEste = array_filter($cursosActuales, fn($id) => $id !== $curso->id);
                if (count($cursosActualesSinEste) >= 2) {
                    return back()->withErrors([
                        'profesor_ids' => "El profesor {$profesor->nombre_completo} ya tiene 2 cursos asignados."
                    ])->withInput();
                }
            }
        }

        $curso->update([
            'nombre'           => $validado['nombre'],
            'descripcion'      => $validado['descripcion'] ?? null,
            'duracion_horas'   => $validado['duracion_horas'],
            'duracion_minutos' => $validado['duracion_minutos'],
            'cupo_maximo'      => $validado['cupo_maximo'],
            'estado'           => $validado['estado'],
        ]);

        $curso->profesores()->sync($validado['profesor_ids'] ?? []);

        return redirect()->route('cursos.index')
            ->with('success', 'Curso actualizado correctamente.');
    }

    public function destroy(Curso $curso)
    {
        if ($curso->alumnosInscritos() > 0) {
            return redirect()->route('cursos.index')
                ->with('error', 'No se puede eliminar un curso con alumnos inscritos.');
        }

        $curso->profesores()->detach();
        $curso->delete();

        return redirect()->route('cursos.index')
            ->with('success', 'Curso eliminado correctamente.');
    }
}
