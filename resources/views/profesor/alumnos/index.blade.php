@extends('layouts.app')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col">
        <h3 class="fw-bold mb-0">Gestión de Alumnos</h3>
        <p class="text-muted">Administra tus alumnos</p>
    </div>
    <div class="col-auto">
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#crearAlumnoModal">
            <i class="bi bi-plus-lg me-2"></i>Nuevo Alumno
        </button>
    </div>
</div>

{{-- Estadísticas rápidas --}}
<div class="row g-3 mb-4">
    <div class="col-sm-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center">
                <h4 class="fw-bold text-success mb-0">{{ $alumnos->count() }}</h4>
                <small class="text-muted">Total alumnos</small>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center">
                <h4 class="fw-bold text-primary mb-0">{{ $alumnos->where('estado', 'Activo')->count() }}</h4>
                <small class="text-muted">Activos</small>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center">
                <h4 class="fw-bold text-secondary mb-0">{{ $alumnos->where('estado', 'Inactivo')->count() }}</h4>
                <small class="text-muted">Inactivos</small>
            </div>
        </div>
    </div>
</div>

@if($errors->any())
<div class="alert alert-danger mb-3">
    <i class="bi bi-exclamation-triangle me-2"></i><strong>Error:</strong>
    <ul class="mb-0 mt-1">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

{{-- Tabla de alumnos --}}
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Teléfono</th>
                    <th>Estado</th>
                    <th class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
            @forelse($alumnos as $alumno)
                <tr>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="avatar me-3" style="width:35px;height:35px;font-size:0.8rem;">
                                {{ strtoupper(substr($alumno->nombre, 0, 2)) }}
                            </div>
                            <span class="fw-medium">{{ $alumno->nombre }}</span>
                        </div>
                    </td>
                    <td><small>{{ $alumno->email ?? '-' }}</small></td>
                    <td>{{ $alumno->telefono ?? '-' }}</td>
                    <td>
                        <span class="badge {{ $alumno->estado === 'Activo' ? 'bg-success' : 'bg-secondary' }}">
                            {{ $alumno->estado }}
                        </span>
                    </td>
                    <td class="text-center">
                        <a href="{{ route('profesor.alumnos.edit', $alumno->id_alumno) }}" class="btn btn-primary btn-sm" title="Editar">
                            <i class="bi bi-pencil"></i>
                        </a>
                        @if($alumno->estado === 'Activo')
                        <button class="btn btn-warning btn-sm btn-desactivar" title="Desactivar y liberar agenda"
                                data-id="{{ $alumno->id_alumno }}"
                                data-nombre="{{ $alumno->nombre }}"
                                data-clases="{{ $alumno->clases->where('estado', 'Programada')->where('fecha_hora', '>=', now())->count() }}">
                            <i class="bi bi-person-slash"></i>
                        </button>
                        @endif
                        <form action="{{ route('profesor.alumnos.destroy', $alumno->id_alumno) }}" method="POST" class="d-inline form-delete">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" title="Eliminar"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">No tienes alumnos registrados.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Modal Crear Alumno --}}
<div class="modal fade" id="crearAlumnoModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('profesor.alumnos.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Nuevo Alumno</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre completo</label>
                        <input type="text" name="nombre" id="nombre" class="form-control" required placeholder="Ej: Juan Pérez">
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" id="email" class="form-control" required placeholder="Ej: alumno@email.com">
                        <small class="text-muted">Se creará una cuenta de acceso con este email.</small>
                    </div>
                    <div class="mb-3">
                        <label for="telefono" class="form-label">Teléfono</label>
                        <input type="text" name="telefono" id="telefono" class="form-control" placeholder="Ej: +595 981 123 456">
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
// Eliminar alumno
document.querySelectorAll('.form-delete').forEach(function(form) {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        Swal.fire({
            title: '¿Eliminar alumno?',
            text: 'Se eliminará permanentemente este alumno',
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

// Desactivar alumno y liberar agenda
document.querySelectorAll('.btn-desactivar').forEach(function(btn) {
    btn.addEventListener('click', function() {
        var id = this.dataset.id;
        var nombre = this.dataset.nombre;
        var clases = parseInt(this.dataset.clases) || 0;

        var textoClases = clases > 0
            ? 'Se eliminarán <b>' + clases + ' clase(s) programada(s)</b> pendiente(s) y se liberará la agenda.'
            : 'No tiene clases programadas pendientes.';

        Swal.fire({
            title: '¿Desactivar a ' + nombre + '?',
            html: textoClases + '<br><small class="text-muted">El historial de clases pasadas se conserva.</small>',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ff9800',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="bi bi-person-slash me-1"></i>Sí, desactivar',
            cancelButtonText: 'Cancelar'
        }).then(function(result) {
            if (result.isConfirmed) {
                // Crear y enviar formulario
                var form = document.createElement('form');
                form.method = 'POST';
                form.action = '/profesor/alumnos/' + id + '/desactivar';

                var csrf = document.createElement('input');
                csrf.type = 'hidden';
                csrf.name = '_token';
                csrf.value = '{{ csrf_token() }}';
                form.appendChild(csrf);

                var method = document.createElement('input');
                method.type = 'hidden';
                method.name = '_method';
                method.value = 'PATCH';
                form.appendChild(method);

                document.body.appendChild(form);
                form.submit();
            }
        });
    });
});
</script>
@endpush
