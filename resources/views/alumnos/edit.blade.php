@extends('layouts.app')

@section('title', 'Editar Alumno')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0"><i class="bi bi-person-gear"></i> Editar Alumno: {{ $alumno->nombre_completo }}</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('alumnos.update', $alumno) }}" method="POST" novalidate>
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="nombre_completo" class="form-label fw-semibold">
                                Nombre Completo <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   class="form-control @error('nombre_completo') is-invalid @enderror"
                                   id="nombre_completo"
                                   name="nombre_completo"
                                   value="{{ old('nombre_completo', $alumno->nombre_completo) }}"
                                   placeholder="Ej: Juan Perez Lopez"
                                   required>
                            @error('nombre_completo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="documento_ci" class="form-label fw-semibold">
                                Documento CI <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   class="form-control @error('documento_ci') is-invalid @enderror"
                                   id="documento_ci"
                                   name="documento_ci"
                                   value="{{ old('documento_ci', $alumno->documento_ci) }}"
                                   placeholder="Ej: 12345678"
                                   required>
                            @error('documento_ci')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="fecha_nacimiento" class="form-label fw-semibold">
                                Fecha de Nacimiento <span class="text-danger">*</span>
                            </label>
                            <input type="date"
                                   class="form-control @error('fecha_nacimiento') is-invalid @enderror"
                                   id="fecha_nacimiento"
                                   name="fecha_nacimiento"
                                   value="{{ old('fecha_nacimiento', $alumno->fecha_nacimiento instanceof \DateTime ? $alumno->fecha_nacimiento->format('Y-m-d') : $alumno->fecha_nacimiento) }}"
                                   required>
                            @error('fecha_nacimiento')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="correo" class="form-label fw-semibold">
                                Correo Electronico <span class="text-danger">*</span>
                            </label>
                            <input type="email"
                                   class="form-control @error('correo') is-invalid @enderror"
                                   id="correo"
                                   name="correo"
                                   value="{{ old('correo', $alumno->correo) }}"
                                   placeholder="Ej: alumno@correo.com"
                                   required>
                            @error('correo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="telefono" class="form-label fw-semibold">Telefono</label>
                            <input type="text"
                                   class="form-control @error('telefono') is-invalid @enderror"
                                   id="telefono"
                                   name="telefono"
                                   value="{{ old('telefono', $alumno->telefono) }}"
                                   placeholder="Ej: +591 70000000">
                            @error('telefono')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="estado" class="form-label fw-semibold">
                                Estado <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('estado') is-invalid @enderror"
                                    id="estado"
                                    name="estado"
                                    required>
                                <option value="">-- Seleccionar estado --</option>
                                <option value="activo" {{ old('estado', $alumno->estado) === 'activo' ? 'selected' : '' }}>Activo</option>
                                <option value="inactivo" {{ old('estado', $alumno->estado) === 'inactivo' ? 'selected' : '' }}>Inactivo</option>
                            </select>
                            @error('estado')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-warning">
                                <i class="bi bi-save"></i> Actualizar Alumno
                            </button>
                            <a href="{{ route('alumnos.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Volver
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
