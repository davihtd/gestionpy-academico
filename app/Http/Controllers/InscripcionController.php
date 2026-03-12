<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\Curso;
use App\Models\Inscripcion;
use App\Models\InscripcionDetalle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InscripcionController extends Controller
{
    public function index()
    {
        $inscripciones = Inscripcion::with(["alumno","usuario","detalles.curso"])
            ->orderBy("created_at","desc")->paginate(10);
        return view("inscripciones.index", compact("inscripciones"));
    }

    public function create()
    {
        $alumnos = Alumno::where("estado","activo")->orderBy("nombre_completo")->get();
        $cursos  = Curso::with("profesores")->where("estado","disponible")->orderBy("nombre")->get();
        return view("inscripciones.create", compact("alumnos","cursos"));
    }

    public function store(Request $request)
    {
        $request->validate([
            "alumno_id"   => "required|exists:alumnos,id",
            "curso_ids"   => "required|array|min:1",
            "curso_ids.*" => "exists:cursos,id",
            "observaciones" => "nullable|string",
        ],["curso_ids.required" => "Debe seleccionar al menos un curso."]);

        $alumno = Alumno::findOrFail($request->alumno_id);

        if (!$alumno->puedeInscribirse()) {
            return back()->withErrors([
                "alumno_id" => "REGLA: El alumno {$alumno->nombre_completo} esta INACTIVO y no puede inscribirse."
            ])->withInput();
        }

        $cursosSeleccionados = Curso::with("profesores")->whereIn("id", $request->curso_ids)->get();
        $errores = [];

        foreach ($cursosSeleccionados as $curso) {
            if ($curso->estado !== "disponible") {
                $errores[] = "El curso [{$curso->nombre}] no esta disponible. Estado actual: {$curso->estado}.";
                continue;
            }
            if (!$curso->tieneCuposDisponibles()) {
                $errores[] = "ALERTA DE CUPO LLENO: El curso [{$curso->nombre}] alcanzo su cupo maximo de {$curso->cupo_maximo} alumnos. No se aceptan mas inscripciones.";
                continue;
            }
            if ($alumno->estaInscriptoEnCurso($curso->id)) {
                $errores[] = "REGLA: El alumno ya esta inscripto en el curso [{$curso->nombre}]. No puede inscribirse 2 veces.";
                continue;
            }
            $profesorActivo = $curso->profesores()->where("estado","activo")->first();
            if (!$profesorActivo) {
                $errores[] = "El curso [{$curso->nombre}] no tiene profesor activo asignado.";
            }
        }

        if (!empty($errores)) {
            return back()->withErrors(["cursos" => $errores])->withInput();
        }

        DB::transaction(function () use ($request, $alumno, $cursosSeleccionados) {
            $inscripcion = Inscripcion::create([
                "alumno_id"         => $alumno->id,
                "fecha_inscripcion" => now()->toDateString(),
                "estado"            => "registrada",
                "total_cursos"      => 0,
                "user_id"           => auth()->id(),
                "observaciones"     => request("observaciones"),
            ]);

            foreach ($cursosSeleccionados as $curso) {
                $profesor = $curso->profesores()->where("estado","activo")->first();
                InscripcionDetalle::create([
                    "inscripcion_id" => $inscripcion->id,
                    "curso_id"       => $curso->id,
                    "profesor_id"    => $profesor ? $profesor->id : null,
                    "estado"         => "activo",
                ]);
                if (!$curso->fresh()->tieneCuposDisponibles()) {
                    $curso->update(["estado" => "cerrado"]);
                }
            }
            $inscripcion->actualizarTotal();
        });

        return redirect()->route("inscripciones.index")->with("success", "Inscripcion registrada exitosamente.");
    }

    public function show(Inscripcion $inscripcion)
    {
        $inscripcion->load(["alumno","usuario","detalles.curso","detalles.profesor"]);
        return view("inscripciones.show", compact("inscripcion"));
    }

    public function confirmar(Inscripcion $inscripcion)
    {
        if ($inscripcion->estado !== "registrada") {
            return back()->with("error", "Solo se pueden confirmar inscripciones en estado registrada.");
        }
        $inscripcion->update(["estado" => "confirmada"]);
        return back()->with("success", "Inscripcion confirmada correctamente.");
    }

    public function anular(Inscripcion $inscripcion)
    {
        if ($inscripcion->estado === "anulada") {
            return back()->with("error", "Esta inscripcion ya fue anulada.");
        }
        DB::transaction(function () use ($inscripcion) {
            $inscripcion->load("detalles.curso");
            $inscripcion->detalles()->update(["estado" => "anulado"]);
            $inscripcion->update(["estado" => "anulada"]);
            foreach ($inscripcion->detalles as $detalle) {
                $c = $detalle->curso;
                if ($c && $c->estado === "cerrado" && $c->fresh()->tieneCuposDisponibles()) {
                    $c->update(["estado" => "disponible"]);
                }
            }
        });
        return back()->with("success", "Inscripcion anulada. Los cupos fueron liberados.");
    }

    public function verificarCupos(Request $request)
    {
        $curso  = Curso::findOrFail($request->curso_id);
        $alumno = $request->alumno_id ? Alumno::find($request->alumno_id) : null;
        return response()->json([
            "tiene_cupo"   => $curso->tieneCuposDisponibles(),
            "inscritos"    => $curso->alumnosInscritos(),
            "cupo_maximo"  => $curso->cupo_maximo,
            "restantes"    => $curso->cuposRestantes(),
            "ya_inscripto" => $alumno ? $alumno->estaInscriptoEnCurso($curso->id) : false,
            "porcentaje"   => $curso->porcentajeOcupacion(),
        ]);
    }
}
