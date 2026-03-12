@extends("layouts.app")
@section("title", "Editar Profesor")
@section("content")
<div class="row justify-content-center">
<div class="col-md-8">
    <div class="card shadow-sm">
        <div class="card-header bg-warning">
            <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Editar Profesor: {{ $profesor->nombre_completo }}</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route("profesores.update", $profesor) }}" enctype="multipart/form-data">
                @csrf @method("PUT")
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Nombre <span class="text-danger">*</span></label>
                        <input type="text" name="nombre" class="form-control" value="{{ old("nombre", $profesor->nombre) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Apellido <span class="text-danger">*</span></label>
                        <input type="text" name="apellido" class="form-control" value="{{ old("apellido", $profesor->apellido) }}" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Documento CI <span class="text-danger">*</span></label>
                        <input type="text" name="documento_ci" class="form-control" value="{{ old("documento_ci", $profesor->documento_ci) }}" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Teléfono</label>
                        <input type="text" name="telefono" class="form-control" value="{{ old("telefono", $profesor->telefono) }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Estado <span class="text-danger">*</span></label>
                        <select name="estado" class="form-select">
                            <option value="activo" {{ old("estado", $profesor->estado) == "activo" ? "selected" : "" }}>Activo</option>
                            <option value="inactivo" {{ old("estado", $profesor->estado) == "inactivo" ? "selected" : "" }}>Inactivo</option>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Correo Electrónico <span class="text-danger">*</span></label>
                        <input type="email" name="correo" class="form-control" value="{{ old("correo", $profesor->correo) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Especialidad <span class="text-danger">*</span></label>
                        <input type="text" name="especialidad" class="form-control" value="{{ old("especialidad", $profesor->especialidad) }}" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Imagen actual</label>
                    <div class="d-flex align-items-center gap-3">
                        @if($profesor->imagen)
                            <img src="{{ asset("storage/" . $profesor->imagen) }}" height="80" class="rounded" alt="foto">
                        @else
                            <span class="text-muted">Sin imagen</span>
                        @endif
                        <div>
                            <input type="file" name="imagen" accept="image/jpg,image/jpeg,image/png"
                                   class="form-control @error("imagen") is-invalid @enderror">
                            <small class="text-muted">Dejar vacío para conservar la imagen actual</small>
                            @error("imagen") <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Observaciones</label>
                    <textarea name="observaciones" class="form-control" rows="3">{{ old("observaciones", $profesor->observaciones) }}</textarea>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save me-1"></i> Actualizar
                    </button>
                    <a href="{{ route("profesores.index") }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
</div>
@endsection
