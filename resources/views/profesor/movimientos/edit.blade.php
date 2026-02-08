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
        <form action="{{ route('profesor.movimientos.update', $movimiento->id_movimiento) }}" method="POST">
            @csrf
            @method('PATCH')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="fecha" class="form-label">Fecha</label>
                    <input type="date" name="fecha" id="fecha" class="form-control @error('fecha') is-invalid @enderror"
                           value="{{ old('fecha', $movimiento->fecha) }}" required>
                    @error('fecha')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="tipo" class="form-label">Tipo</label>
                    <select name="tipo" id="tipo" class="form-select @error('tipo') is-invalid @enderror" required>
                        <option value="Ingreso" {{ old('tipo', $movimiento->tipo) === 'Ingreso' ? 'selected' : '' }}>Ingreso</option>
                        <option value="Egreso" {{ old('tipo', $movimiento->tipo) === 'Egreso' ? 'selected' : '' }}>Egreso</option>
                    </select>
                    @error('tipo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="monto" class="form-label">Monto (₲)</label>
                    <input type="text" id="monto_display" class="form-control input-guarani @error('monto') is-invalid @enderror"
                           value="{{ number_format(old('monto', $movimiento->monto), 0, '', '.') }}" required inputmode="numeric">
                    <input type="hidden" name="monto" id="monto" value="{{ old('monto', $movimiento->monto) }}">
                    @error('monto')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="metodo_pago" class="form-label">Método de pago</label>
                    <select name="metodo_pago" id="metodo_pago" class="form-select @error('metodo_pago') is-invalid @enderror">
                        <option value="">Sin especificar</option>
                        <option value="contado" {{ old('metodo_pago', $movimiento->metodo_pago) === 'contado' ? 'selected' : '' }}>Contado</option>
                        <option value="transferencia" {{ old('metodo_pago', $movimiento->metodo_pago) === 'transferencia' ? 'selected' : '' }}>Transferencia</option>
                        <option value="cuota" {{ old('metodo_pago', $movimiento->metodo_pago) === 'cuota' ? 'selected' : '' }}>Cuota</option>
                    </select>
                    @error('metodo_pago')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="mb-3">
                <label for="descripcion" class="form-label">Descripción</label>
                <input type="text" name="descripcion" id="descripcion" class="form-control @error('descripcion') is-invalid @enderror"
                       value="{{ old('descripcion', $movimiento->descripcion) }}" placeholder="Ej: Pago clase particular, Alquiler pista, etc.">
                @error('descripcion')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Actualizar</button>
                <a href="{{ route('profesor.movimientos.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
