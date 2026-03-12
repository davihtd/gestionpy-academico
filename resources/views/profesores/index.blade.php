@extends("layouts.app")
@section("title", "Profesores")
@section("content")
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-chalkboard-teacher me-2 text-primary"></i>Profesores</h2>
    <a href="{{ route("profesores.create") }}" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i> Nuevo Profesor
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Foto</th>
                    <th>Nombre</th>
                    <th>CI</th>
                    <th>Especialidad</th>
                    <th>Correo</th>
                    <th>Cursos</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($profesores as $profesor)
                <tr>
                    <td>
                        @if($profesor->imagen)
                            <img src="{{ asset("storage/" . $profesor->imagen) }}" width="45" height="45" class="rounded-circle object-fit-cover" alt="foto">
                        @else
                            <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center" style="width:45px;height:45px">
                                <i class="fas fa-user text-white"></i>
                            </div>
                        @endif
                    </td>
                    <td>
                        <strong>{{ $profesor->nombre_completo }}</strong>
                        @if($profesor->observaciones)
                            <br><small class="text-muted"><i class="fas fa-sticky-note"></i> {{ Str::limit($profesor->observaciones, 40) }}</small>
                        @endif
                    </td>
                    <td>{{ $profesor->documento_ci }}</td>
                    <td>{{ $profesor->especialidad }}</td>
                    <td>{{ $profesor->correo }}</td>
                    <td>
                        <span class="badge bg-info">{{ $profesor->cursos->count() }}/2</span>
                    </td>
                    <td>
                        <span class="badge badge-{{ $profesor->estado }}">
                            {{ ucfirst($profesor->estado) }}
                        </span>
                    </td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route("profesores.show", $profesor) }}" class="btn btn-info" title="Ver">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route("profesores.edit", $profesor) }}" class="btn btn-warning" title="Editar">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form method="POST" action="{{ route("profesores.cambiar-estado", $profesor) }}">
                                @csrf @method("PATCH")
                                <button class="btn btn-{{ $profesor->estado === "activo" ? "secondary" : "success" }}" title="Cambiar estado">
                                    <i class="fas fa-power-off"></i>
                                </button>
                            </form>
                            <form method="POST" action="{{ route("profesores.destroy", $profesor) }}"
                                  onsubmit="return confirm("Eliminar al profesor {{ $profesor->nombre_completo }}?")">
                                @csrf @method("DELETE")
                                <button class="btn btn-danger" title="Eliminar">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-4">No hay profesores registrados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $profesores->links() }}</div>
@endsection
