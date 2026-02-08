@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col">
        <h3 class="fw-bold mb-0">Editar Movimiento</h3>
        <p class="text-muted">Modificar datos del movimiento</p>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('superadmin.movimientos.update', $movimiento->id_movimiento) }}" method="POST">
            @csrf
            @method('PATCH')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="fecha" class="form-label">Fecha</label>
                    <input type="date" name="fecha" id="fecha" class="form-control" value="{{ $movimiento->fecha }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="tipo" class="form-label">Tipo</label>
                    <select name="tipo" id="tipo" class="form-select" required>
                        <option value="Ingreso" @if($movimiento->tipo=='Ingreso') selected @endif>Ingreso</option>
                        <option value="Egreso" @if($movimiento->tipo=='Egreso') selected @endif>Egreso</option>
                    </select>
                </div>
            </div>
            <div class="mb-3">
                <label for="descripcion" class="form-label">Descripción</label>
                <input type="text" name="descripcion" id="descripcion" class="form-control" value="{{ $movimiento->descripcion }}">
            </div>
            <div class="mb-3">
                <label for="monto" class="form-label">Monto (₲)</label>
                <input type="text" id="monto_display" class="form-control input-guarani" value="{{ number_format($movimiento->monto, 0, '', '.') }}" required inputmode="numeric">
                <input type="hidden" name="monto" id="monto" value="{{ $movimiento->monto }}">
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Actualizar</button>
                <a href="{{ route('superadmin.movimientos.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
