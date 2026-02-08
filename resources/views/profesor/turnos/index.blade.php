@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col">
        <h3 class="fw-bold mb-0">Mis Turnos Disponibles</h3>
        <p class="text-muted">Define tus horarios para agendar clases</p>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
        <form action="{{ route('profesor.turnos.store') }}" method="POST" class="row g-3 align-items-end">
            @csrf
            <div class="col-md-4">
                <label for="dia_semana" class="form-label">Día</label>
                <select name="dia_semana" id="dia_semana" class="form-select" required>
                    <option value="">Seleccione día</option>
                    <option value="1">Lunes</option>
                    <option value="2">Martes</option>
                    <option value="3">Miércoles</option>
                    <option value="4">Jueves</option>
                    <option value="5">Viernes</option>
                    <option value="6">Sábado</option>
                    <option value="0">Domingo</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="hora_inicio" class="form-label">Hora inicio</label>
                <input type="time" name="hora_inicio" id="hora_inicio" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label for="hora_fin" class="form-label">Hora fin</label>
                <input type="time" name="hora_fin" id="hora_fin" class="form-control" required>
            </div>
            <div class="col-md-2">
                <button class="btn btn-success w-100">Agregar</button>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <h5 class="mb-3">Turnos actuales</h5>
        <table class="table table-bordered table-sm">
            <thead>
                <tr>
                    <th>Día</th>
                    <th>Hora inicio</th>
                    <th>Hora fin</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($turnos as $turno)
                <tr>
                    <td>{{ ["Domingo","Lunes","Martes","Miércoles","Jueves","Viernes","Sábado"][$turno->dia_semana] }}</td>
                    <td>{{ $turno->hora_inicio }}</td>
                    <td>{{ $turno->hora_fin }}</td>
                    <td>
                        <form action="{{ route('profesor.turnos.destroy', $turno->id_turno) }}" method="POST" style="display:inline-block">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Eliminar</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-muted text-center">Sin turnos definidos.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
