@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col">
        <h3 class="fw-bold mb-0">Editar Suscripción</h3>
        <p class="text-muted">Modificar datos de la suscripción</p>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('superadmin.suscripciones.update', $suscripcion->id_suscripcion) }}" method="POST">
            @csrf
            @method('PATCH')
            <div class="mb-3">
                <label for="id_profesor" class="form-label">Profesor</label>
                <select name="id_profesor" id="id_profesor" class="form-select" required>
                    @foreach($profesores as $profesor)
                        <option value="{{ $profesor->id_profesor }}" @if($profesor->id_profesor == $suscripcion->id_profesor) selected @endif>{{ $profesor->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="fecha_inicio" class="form-label">Fecha de Inicio</label>
                    <input type="date" name="fecha_inicio" id="fecha_inicio" class="form-control" value="{{ $suscripcion->fecha_inicio }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="fecha_fin" class="form-label">Fecha de Fin</label>
                    <input type="date" name="fecha_fin" id="fecha_fin" class="form-control" value="{{ $suscripcion->fecha_fin }}">
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="estado" class="form-label">Estado</label>
                    <select name="estado" id="estado" class="form-select" required>
                        <option value="Activa" @if($suscripcion->estado=='Activa') selected @endif>Activa</option>
                        <option value="Vencida" @if($suscripcion->estado=='Vencida') selected @endif>Vencida</option>
                        <option value="Suspendida" @if($suscripcion->estado=='Suspendida') selected @endif>Suspendida</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="monto" class="form-label">Monto (₲)</label>
                    <input type="text" id="monto_display" class="form-control input-guarani" value="{{ number_format($suscripcion->monto, 0, '', '.') }}" required inputmode="numeric">
                    <input type="hidden" name="monto" id="monto" value="{{ $suscripcion->monto }}">
                </div>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Actualizar</button>
                <a href="{{ route('superadmin.suscripciones.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
