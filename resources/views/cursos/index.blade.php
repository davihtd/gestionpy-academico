@extends('layouts.app')

@section('title', 'Cursos')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0"><i class="bi bi-book"></i> Gestion de Cursos</h2>
        <a href="{{ route('cursos.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Nuevo Curso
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

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Nombre</th>
                            <th>Duracion</th>
                            <th>Cupo Maximo</th>
                            <th>Inscritos</th>
                            <th>Cupos Restantes</th>
                            <th>Profesores</th>
                            <th>Estado</th>
                            <th>Ocupacion</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($cursos as $curso)
                            @php
                                $inscritos = $curso->alumnosInscritos();
                                $restantes = $curso->cuposRestantes();
                                $porcentaje = $curso->cupo_maximo > 0 ? round(($inscritos / $curso->cupo_maximo) * 100) : 0;
                                if ($porcentaje >= 90) {
                                    $barClass = 'bg-danger';
                                } elseif ($porcentaje >= 70) {
                                    $barClass = 'bg-warning';
                                } else {
                                    $barClass = 'bg-success';
                                }
                            @endphp
                            <tr>
                                <td class="text-muted">{{ $curso->id }}</td>
                                <td class="fw-semibold">{{ $curso->nombre }}</td>
                                <td>
                                    <span class="badge bg-secondary">
                                        {{ $curso->duracion_horas }}h {{ $curso->duracion_minutos }}min
                                    </span>
                                </td>
                                <td class="text-center">{{ $curso->cupo_maximo }}</td>
                                <td class="text-center">
                                    <span class="fw-bold">{{ $inscritos }}</span>
                                </td>
                                <td class="text-center">
                                    @if($restantes === 0)
                                        <span class="badge bg-danger">LLENO</span>
                                    @elseif($restantes <= 5)
                                        <span class="badge bg-warning text-dark">{{ $restantes }}</span>
                                    @else
                                        <span class="badge bg-success">{{ $restantes }}</span>
                                    @endif
                                </td>
                                <td>
                                    @forelse($curso->profesores as $profesor)
                                        <span class="badge bg-info text-dark me-1">{{ $profesor->nombre_completo }}</span>
                                    @empty
                                        <span class="text-muted fst-italic">Sin asignar</span>
                                    @endforelse
                                </td>
                                <td>
                                    @if($curso->estado === 'disponible')
                                        <span class="badge bg-primary">Disponible</span>
                                    @elseif($curso->estado === 'cerrado')
                                        <span class="badge bg-warning text-dark">Cerrado</span>
                                    @else
                                        <span class="badge bg-secondary">Cancelado</span>
                                    @endif
                                </td>
                                <td style="min-width: 120px;">
                                    <div class="progress" style="height: 18px;" title="{{ $porcentaje }}% ocupado">
                                        <div class="progress-bar {{ $barClass }}"
                                             role="progressbar"
                                             style="width: {{ $porcentaje }}%;"
                                             aria-valuenow="{{ $porcentaje }}"
                                             aria-valuemin="0"
                                             aria-valuemax="100">
                                            {{ $porcentaje }}%
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('cursos.show', $curso) }}" class="btn btn-sm btn-outline-info" title="Ver">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('cursos.edit', $curso) }}" class="btn btn-sm btn-outline-warning" title="Editar">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('cursos.destroy', $curso) }}" method="POST"
                                              onsubmit="return confirm('Esta seguro de eliminar este curso?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center text-muted py-4">
                                    <i class="bi bi-inbox fs-2"></i>
                                    <p class="mt-2">No hay cursos registrados.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @if($cursos instanceof \Illuminate\Pagination\LengthAwarePaginator)
        <div class="mt-3">
            {{ $cursos->links() }}
        </div>
    @endif
</div>
@endsection
