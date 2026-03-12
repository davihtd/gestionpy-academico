@extends('layouts.app')

@section('title', 'Nuevo Curso')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="bi bi-plus-circle"></i> Nuevo Curso</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('cursos.store') }}" method="POST" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="nombre" class="form-label fw-semibold">
                                Nombre del Curso <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   class="form-control @error('nombre') is-invalid @enderror"
                                   id="nombre"
                                   name="nombre"
                                   value="{{ old('nombre') }}"
                                   placeholder="Ej: Programacion Web"
                                   required>
                            @error('nombre')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="descripcion" class="form-label fw-semibold">Descripcion</label>
                            <textarea class="form-control @error('descripcion') is-invalid @enderror"
                                      id="descripcion"
                                      name="descripcion"
                                      rows="3"
                                      placeholder="Descripcion del curso...">{{ old('descripcion') }}</textarea>
                            @error('descripcion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label for="duracion_horas" class="form-label fw-semibold">
                                    Horas <span class="text-danger">*</span>
                                </label>
                                <input type="number"
                                       class="form-control @error('duracion_horas') is-invalid @enderror"
                                       id="duracion_horas"
                                       name="duracion_horas"
                                       value="{{ old('duracion_horas', 0) }}"
                                       min="0"
                                       required>
                                @error('duracion_horas')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="duracion_minutos" class="form-label fw-semibold">
                                    Minutos <span class="text-danger">*</span>
                                </label>
                                <input type="number"
                                       class="form-control @error('duracion_minutos') is-invalid @enderror"
                                       id="duracion_minutos"
                                       name="duracion_minutos"
                                       value="{{ old('duracion_minutos', 0) }}"
                                       min="0"
                                       max="59"
                                       required>
                                @error('duracion_minutos')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="cupo_maximo" class="form-label fw-semibold">
                                    Cupo Maximo <span class="text-danger">*</span>
                                </label>
                                <input type="number"
                                       class="form-control @error('cupo_maximo') is-invalid @enderror"
                                       id="cupo_maximo"
                                       name="cupo_maximo"
                                       value="{{ old('cupo_maximo', 30) }}"
                                       min="1"
                                       max="200"
                                       required>
                                @error('cupo_maximo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="estado" class="form-label fw-semibold">
                                Estado <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('estado') is-invalid @enderror"
                                    id="estado"
                                    name="estado"
                                    required>
                                <option value="disponible" {{ old('estado', 'disponible') === 'disponible' ? 'selected' : '' }}>Disponible</option>
                                <option value="cerrado" {{ old('estado') === 'cerrado' ? 'selected' : '' }}>Cerrado</option>
                                <option value="cancelado" {{ old('estado') === 'cancelado' ? 'selected' : '' }}>Cancelado</option>
                            </select>
                            @error('estado')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Profesores Asignados
                                <span class="text-muted fw-normal small">(maximo 2 por curso)</span>
                            </label>
                            @error('profesor_ids')
                                <div class="alert alert-danger py-2 mb-2">{{ $message }}</div>
                            @enderror
                            <div class="row g-2">
                                @forelse($profesores as $profesor)
                                    @php
                                        $cursosCount = $profesor->cursos()->count();
                                        $maxAlcanzado = $cursosCount >= 2;
                                    @endphp
                                    <div class="col-md-6">
                                        <div class="border rounded p-3 {{ $maxAlcanzado ? 'bg-light opacity-75' : '' }}">
                                            <div class="form-check">
                                                <input type="checkbox"
                                                       class="form-check-input"
                                                       id="profesor_{{ $profesor->id }}"
                                                       name="profesor_ids[]"
                                                       value="{{ $profesor->id }}"
                                                       {{ in_array($profesor->id, old('profesor_ids', [])) ? 'checked' : '' }}
                                                       {{ $maxAlcanzado ? 'disabled' : '' }}>
                                                <label class="form-check-label" for="profesor_{{ $profesor->id }}">
                                                    <span class="fw-semibold">{{ $profesor->nombre_completo }}</span>
                                                    <br>
                                                    <small class="text-muted">({{ $cursosCount }}/2 cursos)</small>
                                                    @if($maxAlcanzado)
                                                        <span class="badge bg-danger ms-1">Max alcanzado</span>
                                                    @elseif($cursosCount === 1)
                                                        <span class="badge bg-warning text-dark ms-1">1 curso asignado</span>
                                                    @else
                                                        <span class="badge bg-success ms-1">Disponible</span>
                                                    @endif
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12">
                                        <p class="text-muted fst-italic">No hay profesores disponibles.</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Crear Curso
                            </button>
                            <a href="{{ route('cursos.index') }}" class="btn btn-secondary">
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
