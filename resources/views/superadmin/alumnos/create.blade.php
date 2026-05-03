@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col">
        <h3 class="fw-bold mb-0">Nuevo Alumno</h3>
        <p class="text-muted">Registrar un nuevo alumno en el sistema con acceso de usuario</p>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('superadmin.alumnos.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre completo</label>
                <input type="text" name="nombre" id="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre') }}" required>
                @error('nombre')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="telefono" class="form-label">Teléfono (opcional)</label>
                <input type="text" name="telefono" id="telefono" class="form-control @error('telefono') is-invalid @enderror" value="{{ old('telefono') }}">
                @error('telefono')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="id_profesor" class="form-label">Profesor asignado</label>
                <select name="id_profesor" id="id_profesor" class="form-select @error('id_profesor') is-invalid @enderror" required>
                    <option value="">-- Seleccionar profesor --</option>
                    @foreach($profesores as $profesor)
                        <option value="{{ $profesor->id_profesor }}" {{ old('id_profesor') == $profesor->id_profesor ? 'selected' : '' }}>
                            {{ $profesor->nombre }}
                        </option>
                    @endforeach
                </select>
                @error('id_profesor')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="alert alert-info" role="alert">
                <i class="bi bi-info-circle me-2"></i>
                <strong>Nota:</strong> Se generará una contraseña temporal y se enviará por email al alumno.
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-success"><i class="bi bi-check-lg me-1"></i>Guardar</button>
                <a href="{{ route('superadmin.alumnos.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
