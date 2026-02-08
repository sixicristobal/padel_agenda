@extends('layouts.app')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col">
        <h3 class="fw-bold mb-0">Ingresos y Egresos</h3>
        <p class="text-muted">Control financiero de tu actividad</p>
    </div>
    <div class="col-auto">
        <a href="{{ route('profesor.movimientos.create') }}" class="btn btn-success">
            <i class="bi bi-plus-lg me-2"></i>Nuevo Movimiento
        </a>
    </div>
</div>

{{-- Resumen financiero --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                         style="width:45px;height:45px;background:rgba(0,230,118,0.15);">
                        <i class="bi bi-arrow-down-circle text-success fs-5"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block">Total Ingresos</small>
                        <h5 class="fw-bold text-success mb-0">₲ {{ number_format($totalIngresos, 0, ',', '.') }}</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                         style="width:45px;height:45px;background:rgba(255,87,34,0.15);">
                        <i class="bi bi-arrow-up-circle text-danger fs-5"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block">Total Egresos</small>
                        <h5 class="fw-bold text-danger mb-0">₲ {{ number_format($totalEgresos, 0, ',', '.') }}</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                         style="width:45px;height:45px;background:rgba(33,150,243,0.15);">
                        <i class="bi bi-wallet2 text-primary fs-5"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block">Balance</small>
                        <h5 class="fw-bold {{ $balance >= 0 ? 'text-success' : 'text-danger' }} mb-0">
                            ₲ {{ number_format($balance, 0, ',', '.') }}
                        </h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Filtros --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body py-3">
        <form method="GET" action="{{ route('profesor.movimientos.index') }}" class="row g-2 align-items-end">
            <div class="col-sm-4">
                <label class="form-label small">Tipo</label>
                <select name="tipo" class="form-select form-select-sm">
                    <option value="">Todos</option>
                    <option value="Ingreso" {{ request('tipo') === 'Ingreso' ? 'selected' : '' }}>Ingresos</option>
                    <option value="Egreso" {{ request('tipo') === 'Egreso' ? 'selected' : '' }}>Egresos</option>
                </select>
            </div>
            <div class="col-sm-4">
                <label class="form-label small">Mes</label>
                <input type="month" name="mes" class="form-control form-control-sm" value="{{ request('mes') }}">
            </div>
            <div class="col-sm-4 d-flex gap-2">
                <button class="btn btn-primary btn-sm"><i class="bi bi-funnel me-1"></i>Filtrar</button>
                <a href="{{ route('profesor.movimientos.index') }}" class="btn btn-outline-secondary btn-sm">Limpiar</a>
            </div>
        </form>
    </div>
</div>

{{-- Tabla de movimientos --}}
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Fecha</th>
                    <th>Tipo</th>
                    <th>Descripción</th>
                    <th>Método</th>
                    <th class="text-end">Monto</th>
                    <th class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
            @forelse($movimientos as $mov)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($mov->fecha)->format('d/m/Y') }}</td>
                    <td>
                        @if($mov->tipo === 'Ingreso')
                            <span class="badge bg-success"><i class="bi bi-arrow-down-short"></i> Ingreso</span>
                        @else
                            <span class="badge bg-danger"><i class="bi bi-arrow-up-short"></i> Egreso</span>
                        @endif
                    </td>
                    <td>{{ $mov->descripcion ?? '-' }}</td>
                    <td>{{ ucfirst($mov->metodo_pago ?? '-') }}</td>
                    <td class="text-end fw-bold {{ $mov->tipo === 'Ingreso' ? 'text-success' : 'text-danger' }}">
                        {{ $mov->tipo === 'Ingreso' ? '+' : '-' }}₲ {{ number_format($mov->monto, 0, ',', '.') }}
                    </td>
                    <td class="text-center">
                        <a href="{{ route('profesor.movimientos.edit', $mov->id_movimiento) }}" class="btn btn-primary btn-sm" title="Editar">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('profesor.movimientos.destroy', $mov->id_movimiento) }}" method="POST" class="d-inline form-delete">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" title="Eliminar"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No hay movimientos registrados.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.form-delete').forEach(function(form) {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        Swal.fire({
            title: '¿Eliminar movimiento?',
            text: 'Esta acción no se puede deshacer',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        }).then(function(result) {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
});
</script>
@endpush
