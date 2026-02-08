@extends('layouts.app')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col">
        <h3 class="fw-bold mb-0">Suscripciones</h3>
        <p class="text-muted">Suscripciones de profesores</p>
    </div>
    <div class="col-auto">
        <a href="{{ route('superadmin.suscripciones.create') }}" class="btn btn-success"><i class="bi bi-plus-lg me-2"></i>Nueva Suscripción</a>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Profesor</th>
                    <th>Fecha Inicio</th>
                    <th>Fecha Fin</th>
                    <th>Estado</th>
                    <th>Monto</th>
                    <th class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
            @forelse($suscripciones as $suscripcion)
                <tr>
                    <td>{{ $suscripcion->id_suscripcion }}</td>
                    <td>{{ $suscripcion->profesor->nombre ?? '-' }}</td>
                    <td>{{ $suscripcion->fecha_inicio }}</td>
                    <td>{{ $suscripcion->fecha_fin ?? '-' }}</td>
                    <td>
                        <span class="badge bg-{{ $suscripcion->estado == 'Activa' ? 'success' : ($suscripcion->estado == 'Vencida' ? 'danger' : 'warning') }}">
                            {{ $suscripcion->estado }}
                        </span>
                    </td>
                    <td>₲ {{ number_format($suscripcion->monto, 0, ',', '.') }}</td>
                    <td class="text-center">
                        <a href="{{ route('superadmin.suscripciones.edit', $suscripcion->id_suscripcion) }}" class="btn btn-primary btn-sm"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('superadmin.suscripciones.destroy', $suscripcion->id_suscripcion) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar suscripción?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No hay suscripciones registradas.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
