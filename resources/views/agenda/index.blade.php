@extends('layouts.app')

@section('title', 'Agenda')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col">
        <h3 class="fw-bold mb-0">Gestión de Clases</h3>
        <p class="text-muted">{{ \Carbon\Carbon::now()->isoFormat('LL') }}</p>
    </div>
    <div class="col-auto">
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalReserva">
            <i class="bi bi-plus-lg me-2"></i>Nueva Clase
        </button>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table mb-0 align-middle text-center">
            <thead class="table-light">
                <tr>
                    <th class="text-center">Hora</th>
                    @foreach($canchas as $cancha)
                        <th>{{ $cancha->nombre_complejo }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($horas as $hora)
                <tr>
                    <td class="time-column py-4">{{ $hora }}</td>
                    @foreach($canchas as $cancha)
                        <td>
                            @php
                                // Buscamos si hay una clase en esta hora y cancha
                                $clase = $clases->where('fecha_hora', date('Y-m-d')." $hora:00")
                                               ->where('cancha_id', $cancha->id)
                                               ->first();
                            @endphp

                            @if($clase)
                                <div class="slot-card slot-booked" onclick="verDetalle({{ $clase->id }})">
                                    <i class="bi bi-lock-fill me-2"></i> {{ $clase->alumno->nombre }}
                                </div>
                            @else
                                <div class="slot-card slot-available" onclick="prepararReserva('{{ $hora }}', {{ $cancha->id }})">
                                    <i class="bi bi-calendar-plus me-2"></i> Libre
                                </div>
                            @endif
                        </td>
                    @endforeach
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalReserva" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('agenda.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Agendar Clase</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Alumno</label>
                        <select name="alumno_id" class="form-select" required>
                            @foreach($alumnos as $alumno)
                                <option value="{{ $alumno->id }}">{{ $alumno->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Cancha</label>
                        <select name="cancha_id" id="modal_cancha_id" class="form-select" required>
                            @foreach($canchas as $cancha)
                                <option value="{{ $cancha->id }}">{{ $cancha->nombre_complejo }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Hora</label>
                        <input type="time" name="hora" id="modal_hora" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success w-100">Confirmar Clase</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function prepararReserva(hora, canchaId) {
        document.getElementById('modal_hora').value = hora;
        document.getElementById('modal_cancha_id').value = canchaId;
        new bootstrap.Modal(document.getElementById('modalReserva')).show();
    }
</script>
@endsection