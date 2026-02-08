@extends('layouts.app')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col">
        <h3 class="fw-bold mb-0">Mis Pistas</h3>
        <p class="text-muted">Gestiona las pistas donde impartes clases</p>
    </div>
    <div class="col-auto">
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#crearPistaModal">
            <i class="bi bi-plus-lg me-2"></i>Nueva Pista
        </button>
    </div>
</div>

@if($canchas->isEmpty())
<div class="card border-0 shadow-sm">
    <div class="card-body text-center py-5">
        <i class="bi bi-pin-map text-muted" style="font-size: 3rem;"></i>
        <h5 class="mt-3 fw-bold">No tienes pistas registradas</h5>
        <p class="text-muted">Agrega tu primera pista para poder crear clases en la agenda.</p>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#crearPistaModal">
            <i class="bi bi-plus-lg me-2"></i>Agregar Pista
        </button>
    </div>
</div>
@else
<div class="row g-3">
    @foreach($canchas as $cancha)
    <div class="col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                             style="width:42px;height:42px;background:rgba(0,230,118,0.12);">
                            <i class="bi bi-pin-map-fill text-success"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0">{{ $cancha->nombre_complejo }}</h6>
                            <small class="text-muted">Pista #{{ $cancha->id_cancha }}</small>
                        </div>
                    </div>
                </div>
                <div class="d-flex align-items-center mb-3">
                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-2">
                        ₲ {{ number_format($cancha->precio_alquiler_hora, 0, ',', '.') }} / hora
                    </span>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('profesor.canchas.edit', $cancha->id_cancha) }}" class="btn btn-primary btn-sm flex-fill">
                        <i class="bi bi-pencil me-1"></i>Editar
                    </a>
                    <form action="{{ route('profesor.canchas.destroy', $cancha->id_cancha) }}" method="POST" class="flex-fill form-delete">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm w-100"><i class="bi bi-trash me-1"></i>Eliminar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endif

{{-- Modal Crear Pista --}}
<div class="modal fade" id="crearPistaModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('profesor.canchas.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Nueva Pista</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nombre_complejo" class="form-label">Nombre del complejo / pista</label>
                        <input type="text" name="nombre_complejo" id="nombre_complejo" class="form-control" required
                               placeholder="Ej: Club Padel Norte - Pista 1">
                    </div>
                    <div class="mb-3">
                        <label for="precio_alquiler_hora" class="form-label">Precio alquiler por hora (₲)</label>
                        <input type="text" id="precio_alquiler_hora_display" class="form-control input-guarani"
                               required placeholder="0" inputmode="numeric">
                        <input type="hidden" name="precio_alquiler_hora" id="precio_alquiler_hora">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success btn-sm"><i class="bi bi-check-lg me-1"></i>Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.form-delete').forEach(function(form) {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        Swal.fire({
            title: '¿Eliminar pista?',
            text: 'Se eliminará permanentemente esta pista',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        }).then(function(result) {
            if (result.isConfirmed) { form.submit(); }
        });
    });
});
</script>
@endpush
