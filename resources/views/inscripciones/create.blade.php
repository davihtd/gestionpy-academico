@extends('layouts.app')

@section('title', 'Nueva Inscripcion')

@section('content')
<div class="container py-4">
    <div class="d-flex align-items-center gap-2 mb-4">
        <a href="{{ route('inscripciones.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <h2 class="fw-bold mb-0"><i class="bi bi-clipboard2-plus"></i> Nueva Inscripcion</h2>
            <p class="text-muted small mb-0">Solo alumnos activos - Solo cursos disponibles</p>
        </div>
    </div>

    <div class="row g-4">
        {{-- Formulario principal --}}
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white fw-semibold border-bottom">
                    Datos de la Inscripcion
                </div>
                <div class="card-body">
                    <form action="{{ route('inscripciones.store') }}" method="POST" id="formInscripcion" novalidate>
                        @csrf

                        {{-- Seleccionar alumno --}}
                        <div class="mb-3">
                            <label for="alumno_id" class="form-label fw-semibold">
                                Alumno <span class="text-danger">*</span>
                                <span class="text-muted fw-normal small">(solo alumnos activos)</span>
                            </label>
                            <select name="alumno_id"
                                    id="alumno_id"
                                    class="form-select @error('alumno_id') is-invalid @enderror"
                                    required
                                    onchange="onAlumnoChange(this.value)">
                                <option value="">-- Seleccionar alumno --</option>
                                @foreach($alumnos as $alumno)
                                    <option value="{{ $alumno->id }}"
                                            {{ old('alumno_id') == $alumno->id ? 'selected' : '' }}>
                                        {{ $alumno->nombre_completo }} - CI: {{ $alumno->documento_ci }}
                                    </option>
                                @endforeach
                            </select>
                            @error('alumno_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Seleccion de cursos --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Cursos <span class="text-danger">*</span>
                                <span class="text-muted fw-normal small">(solo cursos disponibles - puede elegir mas de uno)</span>
                            </label>
                            @error('curso_ids')
                                <div class="alert alert-danger py-2 mb-2">{{ $message }}</div>
                            @enderror

                            <div id="cupos-status" class="mb-2"></div>

                            <div class="row g-2">
                                @forelse($cursos as $curso)
                                    @php
                                        $inscritos = $curso->alumnosInscritos();
                                        $restantes = $curso->cuposRestantes();
                                        $lleno = $restantes === 0;
                                        $pocoCupo = !$lleno && $restantes <= 5;
                                        $porcentaje = $curso->cupo_maximo > 0 ? round(($inscritos / $curso->cupo_maximo) * 100) : 0;
                                    @endphp
                                    <div class="col-md-6">
                                        <div class="border rounded p-3 h-100 {{ $lleno ? 'bg-light opacity-75' : 'curso-card' }}"
                                             id="card-curso-{{ $curso->id }}">
                                            <div class="d-flex align-items-start gap-2">
                                                <input type="checkbox"
                                                       class="form-check-input flex-shrink-0 mt-1 curso-checkbox"
                                                       id="curso_{{ $curso->id }}"
                                                       name="curso_ids[]"
                                                       value="{{ $curso->id }}"
                                                       data-nombre="{{ $curso->nombre }}"
                                                       data-cupo="{{ $curso->cupo_maximo }}"
                                                       data-inscritos="{{ $inscritos }}"
                                                       data-restantes="{{ $restantes }}"
                                                       {{ $lleno ? 'disabled' : '' }}
                                                       {{ in_array($curso->id, old('curso_ids', [])) ? 'checked' : '' }}
                                                       onchange="onCursoChange(this)">
                                                <div class="flex-grow-1">
                                                    <label for="curso_{{ $curso->id }}" class="fw-semibold mb-1 d-block" style="cursor: {{ $lleno ? 'not-allowed' : 'pointer' }}">
                                                        {{ $curso->nombre }}
                                                    </label>
                                                    <div class="text-muted small">
                                                        <i class="bi bi-clock me-1"></i>
                                                        {{ $curso->duracion_horas }}h {{ $curso->duracion_minutos }}min
                                                    </div>
                                                    @forelse($curso->profesores as $prof)
                                                        <div class="text-muted small">
                                                            <i class="bi bi-person-badge me-1"></i>{{ $prof->nombre_completo }}
                                                        </div>
                                                    @empty
                                                        <div class="text-danger small">
                                                            <i class="bi bi-person-x me-1"></i>Sin profesor asignado
                                                        </div>
                                                    @endforelse
                                                    <div class="mt-2">
                                                        <div class="progress" style="height: 8px;">
                                                            <div class="progress-bar {{ $porcentaje >= 90 ? 'bg-danger' : ($porcentaje >= 70 ? 'bg-warning' : 'bg-success') }}"
                                                                 role="progressbar"
                                                                 style="width: {{ $porcentaje }}%;"
                                                                 aria-valuenow="{{ $porcentaje }}"
                                                                 aria-valuemin="0"
                                                                 aria-valuemax="100">
                                                            </div>
                                                        </div>
                                                        <div class="d-flex justify-content-between mt-1">
                                                            <small class="text-muted">{{ $inscritos }}/{{ $curso->cupo_maximo }}</small>
                                                            @if($lleno)
                                                                <small class="text-danger fw-bold">
                                                                    <i class="bi bi-x-circle-fill me-1"></i>CUPO LLENO
                                                                </small>
                                                            @elseif($pocoCupo)
                                                                <small class="text-warning fw-bold">
                                                                    <i class="bi bi-exclamation-triangle-fill me-1"></i>
                                                                    Solo {{ $restantes }} cupo(s)
                                                                </small>
                                                            @else
                                                                <small class="text-success">{{ $restantes }} disponibles</small>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12">
                                        <div class="alert alert-warning mb-0">
                                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                            No hay cursos disponibles en este momento. Todos los cursos estan llenos o cerrados.
                                        </div>
                                    </div>
                                @endforelse
                            </div>
                        </div>

                        {{-- Observaciones --}}
                        <div class="mb-4">
                            <label for="observaciones" class="form-label fw-semibold">Observaciones</label>
                            <textarea class="form-control"
                                      id="observaciones"
                                      name="observaciones"
                                      rows="3"
                                      placeholder="Observaciones adicionales (opcional)...">{{ old('observaciones') }}</textarea>
                        </div>

                        {{-- Resumen de seleccion --}}
                        <div id="resumen-seleccion" class="alert alert-info d-none mb-3">
                            <i class="bi bi-info-circle me-1"></i>
                            Cursos seleccionados: <strong id="count-seleccionados">0</strong>
                            <ul id="lista-seleccionados" class="mb-0 mt-1 small"></ul>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-clipboard2-check"></i> Registrar Inscripcion
                            </button>
                            <a href="{{ route('inscripciones.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x"></i> Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Panel de informacion --}}
        <div class="col-lg-4">
            <div class="card shadow-sm border-0" style="background: #f8fafc;">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3">
                        <i class="bi bi-shield-check me-2 text-primary"></i>Reglas del Sistema
                    </h6>
                    <ul class="list-unstyled mb-0 small">
                        <li class="d-flex gap-2 mb-2">
                            <i class="bi bi-check-circle-fill text-success mt-1 flex-shrink-0"></i>
                            <span>Solo <strong>alumnos activos</strong> pueden inscribirse</span>
                        </li>
                        <li class="d-flex gap-2 mb-2">
                            <i class="bi bi-check-circle-fill text-success mt-1 flex-shrink-0"></i>
                            <span>Solo <strong>cursos disponibles</strong> con cupo se muestran</span>
                        </li>
                        <li class="d-flex gap-2 mb-2">
                            <i class="bi bi-x-circle-fill text-danger mt-1 flex-shrink-0"></i>
                            <span>Un alumno <strong>no puede inscribirse dos veces</strong> al mismo curso</span>
                        </li>
                        <li class="d-flex gap-2 mb-2">
                            <i class="bi bi-exclamation-triangle-fill text-warning mt-1 flex-shrink-0"></i>
                            <span>El cupo maximo es <strong>respetado estrictamente</strong></span>
                        </li>
                        <li class="d-flex gap-2">
                            <i class="bi bi-arrow-counterclockwise text-info mt-1 flex-shrink-0"></i>
                            <span>Anular una inscripcion <strong>libera los cupos</strong></span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
const verificarCuposUrl = "{{ route('inscripciones.verificar-cupos') }}";
const csrfToken = document.querySelector('meta[name="csrf-token"]') ? document.querySelector('meta[name="csrf-token"]').content : '';

function onAlumnoChange(alumnoId) {
    if (!alumnoId) return;
    verificarCuposAlumno(alumnoId);
}

function onCursoChange(checkbox) {
    const card = document.getElementById('card-curso-' + checkbox.value);
    if (checkbox.checked) {
        card.classList.add('border-primary', 'border-2');
    } else {
        card.classList.remove('border-primary', 'border-2');
    }
    actualizarResumen();
}

function actualizarResumen() {
    const checks = document.querySelectorAll('.curso-checkbox:checked');
    const resumen = document.getElementById('resumen-seleccion');
    const countEl = document.getElementById('count-seleccionados');
    const lista = document.getElementById('lista-seleccionados');

    countEl.textContent = checks.length;
    lista.innerHTML = '';
    checks.forEach(function(c) {
        const li = document.createElement('li');
        li.textContent = c.dataset.nombre;
        lista.appendChild(li);
    });
    resumen.classList.toggle('d-none', checks.length === 0);
}

async function verificarCuposAlumno(alumnoId) {
    const statusDiv = document.getElementById('cupos-status');
    try {
        const resp = await fetch(verificarCuposUrl + '?alumno_id=' + alumnoId, {
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            }
        });
        const data = await resp.json();

        if (data.cursos_inscritos && data.cursos_inscritos.length > 0) {
            statusDiv.innerHTML = '<div class="alert alert-warning py-2"><i class="bi bi-exclamation-triangle-fill me-1"></i><strong>Nota:</strong> El alumno ya esta inscrito en: ' + data.cursos_inscritos.join(', ') + '</div>';
        } else {
            statusDiv.innerHTML = '';
        }

        const checks = document.querySelectorAll('.curso-checkbox');
        checks.forEach(function(chk) {
            if (data.cursos_inscritos_ids && data.cursos_inscritos_ids.includes(parseInt(chk.value))) {
                chk.disabled = true;
                chk.checked = false;
                const card = document.getElementById('card-curso-' + chk.value);
                if (card) {
                    if (!card.querySelector('.badge-ya-inscrito')) {
                        const badge = document.createElement('span');
                        badge.className = 'badge bg-warning text-dark mt-1 d-block badge-ya-inscrito';
                        badge.innerHTML = '<i class="bi bi-exclamation-triangle-fill me-1"></i>Ya inscrito';
                        card.appendChild(badge);
                    }
                }
            }
        });
    } catch(e) {
        statusDiv.innerHTML = '';
    }
    actualizarResumen();
}
</script>
@endpush
@endsection
