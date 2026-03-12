@extends('layouts.app')

@section('title', 'Detalle del Curso')

@section('content')
<div class="container py-4">
    <div class="d-flex align-items-center gap-2 mb-4">
        <a href="{{ route('cursos.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <h2 class="fw-bold mb-0">{{ $curso->nombre }}</h2>
            <p class="text-muted small mb-0">Detalle completo del curso</p>
        </div>
    </div>

    @if($curso->cuposRestantes() === 0)
        <div class="alert alert-danger border border-danger d-flex align-items-center gap-3 mb-4" role="alert">
            <i class="bi bi-exclamation-octagon-fill fs-3 flex-shrink-0"></i>
            <div>
                <strong class="d-block fs-5">CUPO LLENO - No se aceptan mas inscripciones</strong>
                <span class="text-muted">Este curso ha alcanzado su capacidad maxima de {{ $curso->cupo_maximo }} alumnos.</span>
            </div>
        </div>
    @endif

    <div class="row g-4">
        {{-- Info principal --}}
        <div class="col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white fw-semibold border-bottom">
                    <i class="bi bi-info-circle me-2 text-primary"></i>Informacion del Curso
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-5 text-muted">Nombre</dt>
                        <dd class="col-sm-7 fw-semibold">{{ $curso->nombre }}</dd>

                        <dt class="col-sm-5 text-muted">Descripcion</dt>
                        <dd class="col-sm-7">
                            {{ $curso->descripcion ?? 'Sin descripcion' }}
                        </dd>

                        <dt class="col-sm-5 text-muted">Duracion</dt>
                        <dd class="col-sm-7">
                            <span class="badge bg-secondary fs-6">
                                {{ $curso->duracion_horas }}h {{ $curso->duracion_minutos }}min
                            </span>
                        </dd>

                        <dt class="col-sm-5 text-muted">Cupo Maximo</dt>
                        <dd class="col-sm-7">
                            <span class="fw-bold">{{ $curso->cupo_maximo }}</span> alumnos
                        </dd>

                        <dt class="col-sm-5 text-muted">Estado</dt>
                        <dd class="col-sm-7">
                            @if($curso->estado === 'disponible')
                                <span class="badge bg-primary fs-6">Disponible</span>
                            @elseif($curso->estado === 'cerrado')
                                <span class="badge bg-warning text-dark fs-6">Cerrado</span>
                            @else
                                <span class="badge bg-secondary fs-6">Cancelado</span>
                            @endif
                        </dd>
                    </dl>
                </div>
                <div class="card-footer bg-white border-top">
                    <a href="{{ route('cursos.edit', $curso) }}" class="btn btn-warning btn-sm w-100">
                        <i class="bi bi-pencil"></i> Editar Curso
                    </a>
                </div>
            </div>
        </div>

        {{-- Ocupacion y profesores --}}
        <div class="col-lg-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold border-bottom">
                    <i class="bi bi-people me-2 text-primary"></i>Ocupacion de Cupos
                </div>
                <div class="card-body">
                    @php
                        $inscritos = $curso->alumnosInscritos();
                        $porcentaje = $curso->cupo_maximo > 0 ? round(($inscritos / $curso->cupo_maximo) * 100) : 0;
                        if ($porcentaje >= 90) {
                            $barColor = 'bg-danger';
                            $textColor = 'text-danger';
                        } elseif ($porcentaje >= 70) {
                            $barColor = 'bg-warning';
                            $textColor = 'text-warning';
                        } else {
                            $barColor = 'bg-success';
                            $textColor = 'text-success';
                        }
                    @endphp
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-semibold">{{ $inscritos }} / {{ $curso->cupo_maximo }} inscritos</span>
                        <span class="fw-bold {{ $textColor }}">{{ $porcentaje }}%</span>
                    </div>
                    <div class="progress mb-2" style="height: 24px;">
                        <div class="progress-bar {{ $barColor }}"
                             role="progressbar"
                             style="width: {{ $porcentaje }}%;"
                             aria-valuenow="{{ $porcentaje }}"
                             aria-valuemin="0"
                             aria-valuemax="100">
                            {{ $porcentaje }}%
                        </div>
                    </div>
                    <div class="d-flex justify-content-between">
                        <small class="text-muted">0 alumnos</small>
                        <small class="text-muted">{{ $curso->cupo_maximo }} alumnos (maximo)</small>
                    </div>
                    <div class="mt-2">
                        @if($curso->cuposRestantes() === 0)
                            <span class="badge bg-danger">Sin cupos disponibles</span>
                        @elseif($curso->cuposRestantes() <= 5)
                            <span class="badge bg-warning text-dark">Quedan {{ $curso->cuposRestantes() }} cupo(s)</span>
                        @else
                            <span class="badge bg-success">{{ $curso->cuposRestantes() }} cupos disponibles</span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Profesores asignados --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold border-bottom">
                    <i class="bi bi-person-badge me-2 text-primary"></i>Profesores Asignados
                </div>
                <div class="card-body">
                    @forelse($curso->profesores as $profesor)
                        <div class="d-flex align-items-center gap-3 mb-2 p-2 border rounded">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center"
                                 style="width: 40px; height: 40px; flex-shrink: 0;">
                                <i class="bi bi-person-fill"></i>
                            </div>
                            <div>
                                <div class="fw-semibold">{{ $profesor->nombre_completo }}</div>
                                @isset($profesor->especialidad)
                                    <small class="text-muted">{{ $profesor->especialidad }}</small>
                                @endisset
                            </div>
                        </div>
                    @empty
                        <p class="text-muted fst-italic mb-0">No hay profesores asignados a este curso.</p>
                    @endforelse
                </div>
            </div>

            {{-- Alumnos inscritos --}}
            <div class="card shadow-sm">
                <div class="card-header bg-white fw-semibold border-bottom">
                    <i class="bi bi-people-fill me-2 text-primary"></i>Alumnos Inscritos
                </div>
                <div class="card-body p-0">
                    @php
                        $detalles = $curso->inscripcionDetalles()
                            ->with('inscripcion.alumno')
                            ->where('estado', 'activo')
                            ->get();
                    @endphp
                    @if($detalles->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Alumno</th>
                                        <th>Documento CI</th>
                                        <th>Estado Inscripcion</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($detalles as $detalle)
                                        <tr>
                                            <td class="fw-semibold">
                                                {{ $detalle->inscripcion->alumno->nombre_completo ?? 'Desconocido' }}
                                            </td>
                                            <td class="text-muted">
                                                {{ $detalle->inscripcion->alumno->documento_ci ?? '-' }}
                                            </td>
                                            <td>
                                                @if($detalle->inscripcion->estado === 'confirmada')
                                                    <span class="badge bg-success">Confirmada</span>
                                                @elseif($detalle->inscripcion->estado === 'registrada')
                                                    <span class="badge bg-secondary">Registrada</span>
                                                @else
                                                    <span class="badge bg-danger">Anulada</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center text-muted py-4">
                            <i class="bi bi-people fs-2 d-block mb-2"></i>
                            No hay alumnos inscritos en este curso.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
