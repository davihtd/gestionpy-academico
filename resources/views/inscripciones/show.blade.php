@extends('layouts.app')

@section('title', 'Detalle de Inscripcion #' . $inscripcion->id)

@section('content')
<div class="container py-4">
    <div class="d-flex align-items-center gap-2 mb-4">
        <a href="{{ route('inscripciones.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <h2 class="fw-bold mb-0">Inscripcion #{{ $inscripcion->id }}</h2>
            <p class="text-muted small mb-0">
                Registrada el
                {{ $inscripcion->fecha_inscripcion instanceof \DateTime ? $inscripcion->fecha_inscripcion->format('d/m/Y') : $inscripcion->fecha_inscripcion }}
                por {{ $inscripcion->usuario->name ?? '-' }}
            </p>
        </div>
        <div class="ms-2">
            @if($inscripcion->estado === 'registrada')
                <span class="badge fs-6" style="background-color: #6f42c1;">Registrada</span>
            @elseif($inscripcion->estado === 'confirmada')
                <span class="badge bg-success fs-6">Confirmada</span>
            @else
                <span class="badge bg-danger fs-6">Anulada</span>
            @endif
        </div>
    </div>

    <div class="row g-4">
        {{-- Card de informacion del alumno --}}
        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header bg-white fw-semibold border-bottom">
                    <i class="bi bi-person-fill me-2 text-primary"></i>Datos del Alumno
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-5 text-muted">Nombre</dt>
                        <dd class="col-sm-7 fw-semibold">{{ $inscripcion->alumno->nombre_completo ?? '-' }}</dd>

                        <dt class="col-sm-5 text-muted">Documento CI</dt>
                        <dd class="col-sm-7"><code>{{ $inscripcion->alumno->documento_ci ?? '-' }}</code></dd>

                        <dt class="col-sm-5 text-muted">Correo</dt>
                        <dd class="col-sm-7">{{ $inscripcion->alumno->correo ?? '-' }}</dd>

                        <dt class="col-sm-5 text-muted">Fecha Inscripcion</dt>
                        <dd class="col-sm-7">
                            {{ $inscripcion->fecha_inscripcion instanceof \DateTime ? $inscripcion->fecha_inscripcion->format('d/m/Y') : $inscripcion->fecha_inscripcion }}
                        </dd>

                        <dt class="col-sm-5 text-muted">Estado</dt>
                        <dd class="col-sm-7">
                            @if($inscripcion->estado === 'registrada')
                                <span class="badge" style="background-color: #6f42c1;">Registrada</span>
                            @elseif($inscripcion->estado === 'confirmada')
                                <span class="badge bg-success">Confirmada</span>
                            @else
                                <span class="badge bg-danger">Anulada</span>
                            @endif
                        </dd>

                        <dt class="col-sm-5 text-muted">Total Cursos</dt>
                        <dd class="col-sm-7">
                            <span class="badge bg-secondary">{{ $inscripcion->total_cursos }}</span>
                        </dd>

                        <dt class="col-sm-5 text-muted">Registrado por</dt>
                        <dd class="col-sm-7">{{ $inscripcion->usuario->name ?? '-' }}</dd>
                    </dl>

                    @if($inscripcion->observaciones)
                        <div class="mt-3 p-2 rounded bg-light">
                            <small class="text-muted d-block mb-1 fw-semibold">Observaciones:</small>
                            <small>{{ $inscripcion->observaciones }}</small>
                        </div>
                    @endif
                </div>
                <div class="card-footer bg-white border-top">
                    <div class="d-flex flex-wrap gap-2">
                        @if($inscripcion->estado === 'registrada')
                            <form action="{{ route('inscripciones.confirmar', $inscripcion) }}" method="POST">
                                @csrf
                                <button type="submit"
                                        class="btn btn-success btn-sm"
                                        onclick="return confirm('Confirmar esta inscripcion?')">
                                    <i class="bi bi-check-circle me-1"></i>Confirmar
                                </button>
                            </form>
                        @endif

                        @if($inscripcion->estado !== 'anulada')
                            <form action="{{ route('inscripciones.anular', $inscripcion) }}" method="POST">
                                @csrf
                                <button type="submit"
                                        class="btn btn-outline-danger btn-sm"
                                        onclick="return confirm('ADVERTENCIA: Anular esta inscripcion? Los cupos seran liberados.')">
                                    <i class="bi bi-x-circle me-1"></i>Anular
                                </button>
                            </form>
                        @endif

                        <a href="{{ route('inscripciones.index') }}" class="btn btn-secondary btn-sm">
                            <i class="bi bi-arrow-left me-1"></i>Volver
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tabla de detalles de cursos --}}
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white fw-semibold border-bottom">
                    <i class="bi bi-book-fill me-2 text-primary"></i>Cursos Inscritos
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Curso</th>
                                    <th>Duracion</th>
                                    <th>Profesor</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($inscripcion->detalles as $detalle)
                                    @php
                                        $curso = $detalle->inscripcion->alumno
                                            ? optional($detalle)->curso
                                            : null;
                                        // Access via relationship: detalle -> curso
                                        $cursoDetalle = $detalle->curso ?? null;
                                    @endphp
                                    <tr class="{{ $detalle->estado === 'anulado' ? 'table-secondary' : '' }}">
                                        <td>
                                            <div class="fw-semibold {{ $detalle->estado === 'anulado' ? 'text-decoration-line-through text-muted' : '' }}">
                                                {{ $cursoDetalle->nombre ?? '-' }}
                                            </div>
                                        </td>
                                        <td class="text-muted small">
                                            @if($cursoDetalle)
                                                {{ $cursoDetalle->duracion_horas }}h {{ $cursoDetalle->duracion_minutos }}min
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>
                                            @if($cursoDetalle)
                                                @forelse($cursoDetalle->profesores as $prof)
                                                    <div class="small">{{ $prof->nombre_completo }}</div>
                                                @empty
                                                    <span class="text-muted small">Sin profesor</span>
                                                @endforelse
                                            @else
                                                <span class="text-muted small">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($detalle->estado === 'activo')
                                                <span class="badge bg-success">Activo</span>
                                            @else
                                                <span class="badge bg-danger">Anulado</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">
                                            No hay detalles de cursos para esta inscripcion.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
