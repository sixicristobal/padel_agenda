@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col">
        <h3 class="fw-bold mb-0">Mi Agenda de Clases</h3>
        <p class="text-muted">Tus clases programadas</p>
    </div>
</div>

{{-- Próximas clases --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white border-0 py-3">
        <h5 class="mb-0 fw-bold"><i class="bi bi-calendar-check me-2 text-success"></i>Próximas Clases</h5>
    </div>
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Fecha</th>
                    <th>Hora</th>
                    <th>Pista</th>
                    <th>Profesor</th>
                    <th class="text-center">Acción</th>
                </tr>
            </thead>
            <tbody>
            @forelse($clases as $clase)
                <tr>
                    <td>{{ $clase->fecha_hora->format('d/m/Y') }}</td>
                    <td>{{ $clase->fecha_hora->format('H:i') }}</td>
                    <td>{{ $clase->cancha->nombre_complejo ?? '-' }}</td>
                    <td>{{ $clase->profesor->nombre ?? '-' }}</td>
                    <td class="text-center">
                        <form action="{{ route('alumno.agenda.cancelar', $clase->id_clase) }}" method="POST" class="form-cancelar d-inline">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-danger btn-sm"><i class="bi bi-x-lg me-1"></i>Cancelar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">No tienes clases programadas.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Historial --}}
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 py-3">
        <h5 class="mb-0 fw-bold"><i class="bi bi-clock-history me-2 text-secondary"></i>Historial de Clases</h5>
    </div>
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Fecha</th>
                    <th>Hora</th>
                    <th>Pista</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
            @forelse($historial as $clase)
                <tr>
                    <td>{{ $clase->fecha_hora->format('d/m/Y') }}</td>
                    <td>{{ $clase->fecha_hora->format('H:i') }}</td>
                    <td>{{ $clase->cancha->nombre_complejo ?? '-' }}</td>
                    <td>
                        @php
                            $badgeClass = match(strtolower($clase->estado)) {
                                'completada' => 'bg-primary',
                                'cancelada' => 'bg-secondary',
                                'ausente' => 'bg-danger',
                                'reprogramada' => 'bg-warning text-dark',
                                default => 'bg-success',
                            };
                        @endphp
                        <span class="badge {{ $badgeClass }}">{{ $clase->estado }}</span>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted py-4">Sin historial de clases.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.form-cancelar').forEach(function(form) {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        Swal.fire({
            title: '¿Cancelar esta clase?',
            text: 'Esta acción no se puede deshacer.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sí, cancelar clase',
            cancelButtonText: 'Volver'
        }).then(function(result) {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
});
</script>
@endpush
