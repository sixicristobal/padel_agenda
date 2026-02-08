@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col">
        <h3 class="fw-bold mb-0">Editar Pista</h3>
        <p class="text-muted">Modificar datos de la pista</p>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('profesor.canchas.update', $cancha->id_cancha) }}" method="POST">
            @csrf
            @method('PATCH')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="nombre_complejo" class="form-label">Nombre del complejo / pista</label>
                    <input type="text" name="nombre_complejo" id="nombre_complejo"
                           class="form-control @error('nombre_complejo') is-invalid @enderror"
                           value="{{ old('nombre_complejo', $cancha->nombre_complejo) }}" required>
                    @error('nombre_complejo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="precio_alquiler_hora" class="form-label">Precio alquiler por hora (₲)</label>
                    <input type="text" id="precio_alquiler_hora_display"
                           class="form-control input-guarani @error('precio_alquiler_hora') is-invalid @enderror"
                           value="{{ number_format(old('precio_alquiler_hora', $cancha->precio_alquiler_hora), 0, '', '.') }}"
                           required inputmode="numeric">
                    <input type="hidden" name="precio_alquiler_hora" id="precio_alquiler_hora"
                           value="{{ old('precio_alquiler_hora', $cancha->precio_alquiler_hora) }}">
                    @error('precio_alquiler_hora')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Actualizar</button>
                <a href="{{ route('profesor.canchas.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
