@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 p-3" style="background:#dbeafe">
                    <i class="bi bi-person-badge-fill fs-3 text-primary"></i>
                </div>
                <div>
                    <div class="fs-2 fw-bold">{{ $stats['profesores_activos'] }}</div>
                    <div class="text-muted small">Profesores Activos</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 p-3" style="background:#dcfce7">
                    <i class="bi bi-people-fill fs-3 text-success"></i>
                </div>
                <div>
                    <div class="fs-2 fw-bold">{{ $stats['alumnos_activos'] }}</div>
                    <div class="text-muted small">Alumnos Activos</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 p-3" style="background:#fef9c3">
                    <i class="bi bi-book-fill fs-3 text-warning"></i>
                </div>
                <div>
                    <div class="fs-2 fw-bold">{{ $stats['cursos_disponibles'] }}</div>
                    <div class="text-muted small">Cursos Disponibles</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 p-3" style="background:#ede9fe">
                    <i class="bi bi-clipboard2-check-fill fs-3" style="color:#7c3aed"></i>
                </div>
                <div>
                    <div class="fs-2 fw-bold">{{ $stats['inscripciones_hoy'] }}</div>
                    <div class="text-muted small">Inscripciones Hoy</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header bg-white border-0 pb-0">
                <h6 class="fw-semibold mb-0"><i class="bi bi-book-fill me-2 text-primary"></i>Cursos y Ocupación</h6>
            </div>
            <div class="card-body">
                @php $cursos = \App\Models\Curso::all() @endphp
                @forelse($cursos as $curso)
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="fw-semibold small">{{ $curso->nombre }}</span>
                        <span class="small text-muted">{{ $curso->alumnosInscritos() }}/{{ $curso->cupo_maximo }}</span>
                    </div>
                    @php $pct = $curso->porcentajeOcupacion() @endphp
                    <div class="progress progress-cupo">
                        <div class="progress-bar
                            @if($pct >= 100) bg-danger
                            @elseif($pct >= 80) bg-warning
                            @else bg-success @endif"
                            style="width:{{ $pct }}%">
                        </div>
                    </div>
                    @if($pct >= 100)
                        <small class="text-danger fw-semibold">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i>CUPO LLENO
                        </small>
                    @elseif($pct >= 80)
                        <small class="text-warning fw-semibold">
                            <i class="bi bi-exclamation-circle-fill me-1"></i>Quedan {{ $curso->cuposRestantes() }} cupos
                        </small>
                    @endif
                </div>
                @empty
                    <p class="text-muted mb-0">No hay cursos registrados.</p>
                @endforelse
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header bg-white border-0 pb-0">
                <h6 class="fw-semibold mb-0"><i class="bi bi-clock-history me-2 text-primary"></i>Últimas Inscripciones</h6>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @foreach(\App\Models\Inscripcion::with('alumno')->latest()->limit(6)->get() as $ins)
                    <a href="{{ route('inscripciones.show', $ins) }}"
                       class="list-group-item list-group-item-action border-0 px-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-semibold small">{{ $ins->alumno->nombre_completo ?? '-' }}</div>
                                <div class="text-muted" style="font-size:.75rem">
                                    {{ $ins->fecha_inscripcion->format('d/m/Y') }} · {{ $ins->total_cursos }} curso(s)
                                </div>
                            </div>
                            <span class="badge badge-{{ $ins->estado }}">{{ ucfirst($ins->estado) }}</span>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
