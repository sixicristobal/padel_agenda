@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col">
        <h3 class="fw-bold mb-0">Crear Nueva Clase</h3>
        <p class="text-muted">Agendar una clase individual o recurrente</p>
    </div>
</div>

@if($canchas->isEmpty())
<div class="alert alert-warning d-flex align-items-center">
    <i class="bi bi-exclamation-triangle me-2 fs-5"></i>
    <div>
        <strong>No tienes pistas registradas.</strong>
        <a href="{{ route('profesor.canchas.index') }}" class="alert-link">Agrega una pista primero</a> para poder crear clases.
    </div>
</div>
@else
@if($errors->any())
<div class="alert alert-danger mb-3">
    <i class="bi bi-exclamation-triangle me-2"></i><strong>Errores de validación:</strong>
    <ul class="mb-0 mt-1">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('profesor.clases.store') }}" method="POST" id="formClase">
            @csrf

            {{-- Fecha, Hora, Pista, Alumno --}}
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="fecha" class="form-label">Fecha de inicio</label>
                    <input type="date" name="fecha" id="fecha" class="form-control @error('fecha') is-invalid @enderror"
                           value="{{ old('fecha', $fechaPreseleccionada ?? '') }}" required>
                    @error('fecha')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="hora" class="form-label">Hora</label>
                    <input type="time" name="hora" id="hora" class="form-control @error('hora') is-invalid @enderror"
                           value="{{ old('hora') }}" required>
                    @error('hora')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="id_cancha" class="form-label">Pista</label>
                    <select name="id_cancha" id="id_cancha" class="form-select @error('id_cancha') is-invalid @enderror" required>
                        <option value="">Seleccione pista</option>
                        @foreach($canchas as $cancha)
                            <option value="{{ $cancha->id_cancha }}" {{ old('id_cancha', $canchaDefault ?? '') == $cancha->id_cancha ? 'selected' : '' }}>
                                {{ $cancha->nombre_complejo }} - ₲ {{ number_format($cancha->precio_alquiler_hora, 0, ',', '.') }}/h
                            </option>
                        @endforeach
                    </select>
                    @error('id_cancha')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="id_alumno" class="form-label">Alumno</label>
                    <select name="id_alumno" id="id_alumno" class="form-select @error('id_alumno') is-invalid @enderror" required>
                        <option value="">Seleccione alumno</option>
                        @foreach($alumnos as $alumno)
                            <option value="{{ $alumno->id_alumno }}" {{ old('id_alumno') == $alumno->id_alumno ? 'selected' : '' }}>
                                {{ $alumno->nombre }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_alumno')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <hr class="my-3">

            {{-- Toggle Recurrencia --}}
            <div class="mb-3">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="recurrente" name="recurrente" value="1"
                           {{ old('recurrente') ? 'checked' : '' }} style="transform: scale(1.3);">
                    <label class="form-check-label fw-bold ms-2" for="recurrente">
                        <i class="bi bi-arrow-repeat me-1"></i>Clase recurrente
                    </label>
                </div>
                <small class="text-muted">Genera clases automáticamente hasta fin de mes.</small>
            </div>

            {{-- Panel de Recurrencia (oculto por defecto) --}}
            <div id="panelRecurrencia" class="d-none">
                <div class="card bg-light border-0 mb-3">
                    <div class="card-body">
                        {{-- Tipo de recurrencia --}}
                        <label class="form-label fw-bold mb-2">
                            <i class="bi bi-gear me-1"></i>Tipo de recurrencia:
                        </label>
                        <input type="hidden" name="tipo_recurrencia" id="tipo_recurrencia" value="{{ old('tipo_recurrencia', 'dias') }}">
                        <div class="d-flex gap-2 mb-3">
                            <button type="button" class="btn btn-sm btn-tipo-rec active" data-tipo="dias">
                                <i class="bi bi-calendar-week me-1"></i>Por días de la semana
                            </button>
                            <button type="button" class="btn btn-sm btn-tipo-rec" data-tipo="semanal">
                                <i class="bi bi-clock me-1"></i>Mismo día y hora (semanal)
                            </button>
                        </div>

                        {{-- Opción 1: Por días de la semana --}}
                        <div id="panelDias">
                            <label class="form-label fw-bold mb-3">
                                <i class="bi bi-calendar-week me-1"></i>Repetir los días:
                            </label>
                            @error('dias_semana')
                                <div class="text-danger small mb-2">{{ $message }}</div>
                            @enderror
                            <div class="row g-2">
                                @php
                                    $dias = [1 => 'Lunes', 2 => 'Martes', 3 => 'Miércoles', 4 => 'Jueves', 5 => 'Viernes', 6 => 'Sábado'];
                                    $oldDias = old('dias_semana', []);
                                @endphp
                                @foreach($dias as $num => $nombre)
                                <div class="col-6 col-sm-4 col-md-2">
                                    <input type="checkbox" class="btn-check dia-check" name="dias_semana[]"
                                           value="{{ $num }}" id="dia{{ $num }}"
                                           {{ in_array($num, $oldDias) ? 'checked' : '' }}>
                                    <label class="btn btn-outline-success w-100 btn-sm" for="dia{{ $num }}">
                                        {{ $nombre }}
                                    </label>
                                </div>
                                @endforeach
                            </div>

                            {{-- Toggle Distintos Horarios --}}
                            <div class="mt-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="distintos_horarios"
                                           name="distintos_horarios" value="1"
                                           {{ old('distintos_horarios') ? 'checked' : '' }} style="transform: scale(1.2);">
                                    <label class="form-check-label fw-bold ms-1" for="distintos_horarios">
                                        <i class="bi bi-clock-history me-1"></i>¿Distintos horarios por día?
                                    </label>
                                </div>
                                <small class="text-muted">Permite asignar un horario diferente a cada día seleccionado.</small>
                            </div>

                            {{-- Campos de hora por día (ocultos por defecto) --}}
                            <div id="panelHorasPorDia" class="d-none mt-3">
                                <div class="row g-2">
                                    @foreach($dias as $num => $nombre)
                                    <div class="col-sm-6 col-md-4 hora-dia-wrapper d-none" id="horaDiaWrapper{{ $num }}">
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text fw-bold" style="min-width: 90px;">{{ $nombre }}</span>
                                            <input type="time" class="form-control hora-dia-input"
                                                   name="horarios_dia[{{ $num }}]" id="horaDia{{ $num }}"
                                                   value="{{ old('horarios_dia.'.$num) }}">
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        {{-- Opción 2: Mismo día y hora semanal --}}
                        <div id="panelSemanal" class="d-none">
                            <div class="alert alert-secondary py-2 mb-0 small">
                                <i class="bi bi-info-circle me-1"></i>
                                Se repetirá cada semana el <strong id="diaSemanalTexto">--</strong>
                                a las <strong id="horaSemanalTexto">--:--</strong> hasta fin de mes.
                                <br><small class="text-muted">El día y hora se toman automáticamente de los campos de arriba.</small>
                            </div>
                        </div>

                        {{-- Preview de clases a generar (compartido) --}}
                        <div id="previewRecurrencia" class="mt-3 d-none">
                            <div class="alert alert-info py-2 mb-0 small">
                                <i class="bi bi-info-circle me-1"></i>
                                Se crearán <strong id="cantidadClases">0</strong> clases desde el
                                <strong id="fechaDesde"></strong> hasta el <strong id="fechaHasta"></strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button class="btn btn-success" id="btnGuardar">
                    <i class="bi bi-check-lg me-1"></i><span id="btnTexto">Guardar Clase</span>
                </button>
                <a href="{{ route('profesor.clases.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    var toggleRec = document.getElementById('recurrente');
    var panel = document.getElementById('panelRecurrencia');
    var preview = document.getElementById('previewRecurrencia');
    var btnTexto = document.getElementById('btnTexto');
    var inputFecha = document.getElementById('fecha');
    var inputHora = document.getElementById('hora');
    var diasChecks = document.querySelectorAll('.dia-check');
    var tipoInput = document.getElementById('tipo_recurrencia');
    var btnsRec = document.querySelectorAll('.btn-tipo-rec');
    var panelDias = document.getElementById('panelDias');
    var panelSemanal = document.getElementById('panelSemanal');

    // Distintos horarios
    var toggleDistintos = document.getElementById('distintos_horarios');
    var panelHorasPorDia = document.getElementById('panelHorasPorDia');

    var nombresISO = {1:'Lunes',2:'Martes',3:'Miércoles',4:'Jueves',5:'Viernes',6:'Sábado',7:'Domingo'};

    if (!toggleRec) return;

    function getTipoRec() {
        return tipoInput.value || 'dias';
    }

    function setTipoRec(tipo) {
        tipoInput.value = tipo;
        btnsRec.forEach(function(b) {
            if (b.dataset.tipo === tipo) {
                b.classList.add('active');
                b.classList.remove('btn-outline-secondary');
                b.classList.add('btn-success');
            } else {
                b.classList.remove('active');
                b.classList.remove('btn-success');
                b.classList.add('btn-outline-secondary');
            }
        });

        if (tipo === 'dias') {
            panelDias.classList.remove('d-none');
            panelSemanal.classList.add('d-none');
        } else {
            panelDias.classList.add('d-none');
            panelSemanal.classList.remove('d-none');
            actualizarInfoSemanal();
        }
        calcularPreview();
    }

    // --- Distintos Horarios ---
    function sincronizarHorasDia() {
        if (!toggleDistintos || !toggleDistintos.checked) return;
        var horaBase = inputHora.value;
        // Mostrar/ocultar inputs según días seleccionados
        diasChecks.forEach(function(cb) {
            var num = cb.value;
            var wrapper = document.getElementById('horaDiaWrapper' + num);
            var input = document.getElementById('horaDia' + num);
            if (cb.checked) {
                wrapper.classList.remove('d-none');
                // Pre-llenar con hora base si está vacío
                if (!input.value && horaBase) input.value = horaBase;
            } else {
                wrapper.classList.add('d-none');
                input.value = '';
            }
        });
    }

    function toggleDistintosHorarios() {
        if (toggleDistintos.checked) {
            panelHorasPorDia.classList.remove('d-none');
            sincronizarHorasDia();
        } else {
            panelHorasPorDia.classList.add('d-none');
        }
    }

    if (toggleDistintos) {
        toggleDistintos.addEventListener('change', toggleDistintosHorarios);
    }
    // --- Fin Distintos Horarios ---

    function actualizarInfoSemanal() {
        var fecha = inputFecha.value;
        var hora = inputHora.value;
        var diaTexto = document.getElementById('diaSemanalTexto');
        var horaTexto = document.getElementById('horaSemanalTexto');

        if (fecha) {
            var d = new Date(fecha + 'T12:00:00');
            var diaISO = d.getDay() === 0 ? 7 : d.getDay();
            diaTexto.textContent = nombresISO[diaISO] || '--';
        } else {
            diaTexto.textContent = '--';
        }
        horaTexto.textContent = hora || '--:--';
    }

    function togglePanel() {
        if (toggleRec.checked) {
            panel.classList.remove('d-none');
            btnTexto.textContent = 'Generar Clases Recurrentes';
            setTipoRec(getTipoRec());
        } else {
            panel.classList.add('d-none');
            preview.classList.add('d-none');
            btnTexto.textContent = 'Guardar Clase';
        }
    }

    function calcularPreview() {
        if (!toggleRec.checked) return;

        var fecha = inputFecha.value;
        if (!fecha) { preview.classList.add('d-none'); return; }

        var tipo = getTipoRec();
        var diasSeleccionados = [];

        if (tipo === 'dias') {
            diasChecks.forEach(function(cb) {
                if (cb.checked) diasSeleccionados.push(parseInt(cb.value));
            });
            if (diasSeleccionados.length === 0) { preview.classList.add('d-none'); return; }
        } else {
            var d = new Date(fecha + 'T12:00:00');
            var diaISO = d.getDay() === 0 ? 7 : d.getDay();
            diasSeleccionados = [diaISO];
        }

        var inicio = new Date(fecha + 'T12:00:00');
        var finMes = new Date(inicio.getFullYear(), inicio.getMonth() + 1, 0);
        var count = 0;
        var cursor = new Date(inicio);

        while (cursor <= finMes) {
            var curISO = cursor.getDay() === 0 ? 7 : cursor.getDay();
            if (diasSeleccionados.indexOf(curISO) !== -1) {
                count++;
            }
            cursor.setDate(cursor.getDate() + 1);
        }

        document.getElementById('cantidadClases').textContent = count;
        document.getElementById('fechaDesde').textContent = inicio.toLocaleDateString('es-ES');
        document.getElementById('fechaHasta').textContent = finMes.toLocaleDateString('es-ES');
        preview.classList.remove('d-none');
    }

    // Botones de tipo de recurrencia
    btnsRec.forEach(function(btn) {
        btn.addEventListener('click', function() {
            setTipoRec(this.dataset.tipo);
        });
    });

    toggleRec.addEventListener('change', function() {
        togglePanel();
        calcularPreview();
    });

    inputFecha.addEventListener('change', function() {
        if (getTipoRec() === 'semanal') actualizarInfoSemanal();
        calcularPreview();
    });

    inputHora.addEventListener('change', function() {
        if (getTipoRec() === 'semanal') actualizarInfoSemanal();
    });

    diasChecks.forEach(function(cb) {
        cb.addEventListener('change', function() {
            sincronizarHorasDia();
            calcularPreview();
        });
    });

    // Antes de submit: desactivar inputs de horarios_dia para días NO seleccionados
    document.getElementById('formClase').addEventListener('submit', function() {
        if (toggleRec.checked && getTipoRec() === 'dias' && toggleDistintos && toggleDistintos.checked) {
            diasChecks.forEach(function(cb) {
                var num = cb.value;
                var input = document.getElementById('horaDia' + num);
                if (!cb.checked) {
                    input.disabled = true;
                }
            });
        }
    });

    // Estado inicial
    togglePanel();
    if (getTipoRec() === 'semanal') actualizarInfoSemanal();
    toggleDistintosHorarios();
    calcularPreview();
});
</script>
@endpush
