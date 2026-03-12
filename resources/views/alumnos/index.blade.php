@extends("layouts.app")
@section("title", "Alumnos")
@section("content")
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-user-graduate me-2 text-success"></i>Alumnos</h2>
    <a href="{{ route("alumnos.create") }}" class="btn btn-success">
        <i class="fas fa-plus me-1"></i> Nuevo Alumno
    </a>
</div>
<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr><th>Nombre Completo</th><th>CI</th><th>Fecha Nac.</th><th>Correo</th><th>Inscripciones</th><th>Estado</th><th>Acciones</th></tr>
            </thead>
            <tbody>
                @forelse($alumnos as $alumno)
                <tr>
                    <td><strong>{{ $alumno->nombre_completo }}</strong></td>
                    <td>{{ $alumno->documento_ci }}</td>
                    <td>{{ $alumno->fecha_nacimiento->format("d/m/Y") }}</td>
                    <td>{{ $alumno->correo }}</td>
                    <td><span class="badge bg-info">{{ $alumno->inscripciones_count ?? $alumno->inscripciones->count() }}</span></td>
                    <td><span class="badge badge-{{ $alumno->estado }}">{{ ucfirst($alumno->estado) }}</span></td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route("alumnos.show", $alumno) }}" class="btn btn-info"><i class="fas fa-eye"></i></a>
                            <a href="{{ route("alumnos.edit", $alumno) }}" class="btn btn-warning"><i class="fas fa-edit"></i></a>
                            <form method="POST" action="{{ route("alumnos.cambiar-estado", $alumno) }}">
                                @csrf @method("PATCH")
                                <button class="btn btn-{{ $alumno->estado === "activo" ? "secondary" : "success" }}" title="Cambiar estado">
                                    <i class="fas fa-power-off"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-4 text-muted">No hay alumnos registrados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $alumnos->links() }}</div>
@endsection
