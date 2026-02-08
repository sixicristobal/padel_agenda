@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col">
        <h3 class="fw-bold mb-0">Editar Clase</h3>
        <p class="text-muted">Modificar datos de la clase</p>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('profesor.clases.update', $clase->id_clase) }}" method="POST">
            @csrf
            @method('PATCH')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="fecha" class="form-label">Fecha</label>
                    <input type="date" name="fecha" id="fecha" class="form-control @error('fecha') is-invalid @enderror"
                           value="{{ old('fecha', $clase->fecha_hora ? $clase->fecha_hora->format('Y-m-d') : '') }}" required>
                    @error('fecha')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="hora" class="form-label">Hora</label>
                    <input type="time" name="hora" id="hora" class="form-control @error('hora') is-invalid @enderror"
                           value="{{ old('hora', $clase->fecha_hora ? $clase->fecha_hora->format('H:i') : '') }}" required>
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
                            <option value="{{ $cancha->id_cancha }}" {{ old('id_cancha', $clase->id_cancha) == $cancha->id_cancha ? 'selected' : '' }}>
                                {{ $cancha->nombre_complejo }}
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
                            <option value="{{ $alumno->id_alumno }}" {{ old('id_alumno', $clase->id_alumno) == $alumno->id_alumno ? 'selected' : '' }}>
                                {{ $alumno->nombre }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_alumno')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Actualizar Clase</button>
                <a href="{{ route('profesor.clases.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
