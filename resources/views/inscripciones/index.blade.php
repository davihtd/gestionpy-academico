@extends('layouts.app')

@section('title', 'Inscripciones')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0"><i class="bi bi-clipboard2-check"></i> Gestion de Inscripciones</h2>
        <a href="{{ route('inscripciones.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Nueva Inscripcion
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Estadisticas --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-secondary bg-opacity-10 p-3">
                        <i class="bi bi-clipboard2 fs-4 text-secondary"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Registradas</div>
                        <div class="fw-bold fs-4">
                            {{ $inscripciones->where('estado', 'registrada')->count() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-success bg-opacity-10 p-3">
                        <i class="bi bi-clipboard2-check fs-4 text-success"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Confirmadas</div>
                        <div class="fw-bold fs-4">
                            {{ $inscripciones->where('estado', 'confirmada')->count() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-danger bg-opacity-10 p-3">
                        <i class="bi bi-clipboard2-x fs-4 text-danger"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Anuladas</div>
                        <div class="fw-bold fs-4">
                            {{ $inscripciones->where('estado', 'anulada')->count() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>#ID</th>
                            <th>Alumno</th>
                            <th>Fecha Inscripcion</th>
                            <th>Total Cursos</th>
                            <th>Estado</th>
                            <th>Registrado por</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($inscripciones as $ins)
                            <tr>
                                <td class="text-muted fw-bold">#{{ $ins->id }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $ins->alumno->nombre_completo ?? '-' }}</div>
                                    <div class="text-muted small">CI: {{ $ins->alumno->documento_ci ?? '' }}</div>
                                </td>
                                <td>
                                    {{ $ins->fecha_inscripcion instanceof \DateTime ? $ins->fecha_inscripcion->format('d/m/Y') : $ins->fecha_inscripcion }}
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-secondary">{{ $ins->total_cursos }}</span>
                                </td>
                                <td>
                                    @if($ins->estado === 'registrada')
                                        <span class="badge bg-purple" style="background-color: #6f42c1;">Registrada</span>
                                    @elseif($ins->estado === 'confirmada')
                                        <span class="badge bg-success">Confirmada</span>
                                    @else
                                        <span class="badge bg-danger">Anulada</span>
                                    @endif
                                </td>
                                <td class="text-muted small">{{ $ins->usuario->name ?? '-' }}</td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('inscripciones.show', $ins) }}"
                                           class="btn btn-sm btn-outline-info" title="Ver detalle">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @if($ins->estado === 'registrada')
                                            <form action="{{ route('inscripciones.confirmar', $ins) }}"
                                                  method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-success"
                                                        title="Confirmar"
                                                        onclick="return confirm('Confirmar la inscripcion #{{ $ins->id }}?')">
                                                    <i class="bi bi-check-circle"></i>
                                                </button>
                                            </form>
                                        @endif
                                        @if($ins->estado !== 'anulada')
                                            <form action="{{ route('inscripciones.anular', $ins) }}"
                                                  method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-danger"
                                                        title="Anular"
                                                        onclick="return confirm('ADVERTENCIA: Anular la inscripcion #{{ $ins->id }}? Los cupos seran liberados.')">
                                                    <i class="bi bi-x-circle"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-5">
                                    <i class="bi bi-clipboard2 fs-2 d-block mb-2"></i>
                                    No hay inscripciones registradas.
                                    <a href="{{ route('inscripciones.create') }}" class="d-block mt-1">
                                        Registrar la primera
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @if($inscripciones instanceof \Illuminate\Pagination\LengthAwarePaginator && $inscripciones->hasPages())
        <div class="mt-3">
            {{ $inscripciones->links() }}
        </div>
    @endif
</div>
@endsection
