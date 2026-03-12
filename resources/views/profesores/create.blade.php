@extends("layouts.app")
@section("title", "Nuevo Profesor")
@section("content")
<div class="row justify-content-center">
<div class="col-md-8">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="fas fa-user-plus me-2"></i>Registrar Nuevo Profesor</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route("profesores.store") }}" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Nombre <span class="text-danger">*</span></label>
                        <input type="text" name="nombre" class="form-control @error("nombre") is-invalid @enderror"
                               value="{{ old("nombre") }}" required>
                        @error("nombre") <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Apellido <span class="text-danger">*</span></label>
                        <input type="text" name="apellido" class="form-control @error("apellido") is-invalid @enderror"
                               value="{{ old("apellido") }}" required>
                        @error("apellido") <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Documento CI <span class="text-danger">*</span></label>
                        <input type="text" name="documento_ci" class="form-control @error("documento_ci") is-invalid @enderror"
                               value="{{ old("documento_ci") }}" required>
                        @error("documento_ci") <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Teléfono</label>
                        <input type="text" name="telefono" class="form-control" value="{{ old("telefono") }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Estado <span class="text-danger">*</span></label>
                        <select name="estado" class="form-select" required>
                            <option value="activo" {{ old("estado") == "activo" ? "selected" : "" }}>Activo</option>
                            <option value="inactivo" {{ old("estado") == "inactivo" ? "selected" : "" }}>Inactivo</option>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Correo Electrónico <span class="text-danger">*</span></label>
                        <input type="email" name="correo" class="form-control @error("correo") is-invalid @enderror"
                               value="{{ old("correo") }}" required>
                        @error("correo") <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Especialidad <span class="text-danger">*</span></label>
                        <input type="text" name="especialidad" class="form-control @error("especialidad") is-invalid @enderror"
                               value="{{ old("especialidad") }}" required>
                        @error("especialidad") <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">
                        Imagen <span class="text-danger">*</span>
                        <small class="text-muted">(JPG/PNG, max 2MB)</small>
                    </label>
                    <input type="file" name="imagen" accept="image/jpg,image/jpeg,image/png"
                           class="form-control @error("imagen") is-invalid @enderror" required>
                    @error("imagen") <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Observaciones</label>
                    <textarea name="observaciones" class="form-control" rows="3"
                              placeholder="Observaciones sobre el profesor...">{{ old("observaciones") }}</textarea>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Guardar Profesor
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
