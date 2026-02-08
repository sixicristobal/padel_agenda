@extends('layouts.app')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col">
        <h3 class="fw-bold mb-0">Agenda de Clases</h3>
        <p class="text-muted">Calendario y listado de clases programadas</p>
    </div>
    <div class="col-auto">
        <a href="{{ route('profesor.clases.create') }}" class="btn btn-success"><i class="bi bi-plus-lg me-2"></i>Nueva Clase</a>
    </div>
</div>

{{-- Calendario --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-3 p-md-4">
        <div id="profesor-calendar"></div>
    </div>
</div>

{{-- Tabla de clases --}}
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom py-3">
        <h6 class="mb-0 fw-bold">Listado de Clases</h6>
    </div>
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Fecha</th>
                    <th>Hora</th>
                    <th>Pista</th>
                    <th>Alumno</th>
                    <th>Estado</th>
                    <th class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
            @forelse($clases as $clase)
                <tr>
                    <td>{{ $clase->fecha_hora ? $clase->fecha_hora->format('d/m/Y') : '-' }}</td>
                    <td>{{ $clase->fecha_hora ? $clase->fecha_hora->format('H:i') : '-' }}</td>
                    <td>{{ $clase->cancha->nombre_complejo ?? '-' }}</td>
                    <td>{{ $clase->alumno->nombre ?? '-' }}</td>
                    <td>
                        @php
                            $badgeClass = match(strtolower($clase->estado ?? '')) {
                                'programada' => 'bg-success',
                                'completada' => 'bg-primary',
                                'ausente' => 'bg-danger',
                                'reprogramada' => 'bg-warning text-dark',
                                'cancelada' => 'bg-secondary',
                                default => 'bg-light text-dark',
                            };
                        @endphp
                        <span class="badge {{ $badgeClass }}">{{ $clase->estado ?? '-' }}</span>
                    </td>
                    <td class="text-center">
                        <a href="{{ route('profesor.clases.edit', $clase->id_clase) }}" class="btn btn-primary btn-sm" title="Editar">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('profesor.clases.destroy', $clase->id_clase) }}" method="POST" class="d-inline form-delete">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" title="Eliminar"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No hay clases agendadas.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Modal detalle evento --}}
<div class="modal fade" id="eventoModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Detalle de Clase</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p><strong>Alumno:</strong> <span id="modal-alumno"></span></p>
                <p><strong>Pista:</strong> <span id="modal-cancha"></span></p>
                <p><strong>Fecha/Hora:</strong> <span id="modal-fecha"></span></p>
                <p><strong>Estado:</strong> <span id="modal-estado"></span></p>
            </div>
            <div class="modal-footer">
                <a href="#" id="modal-edit-btn" class="btn btn-primary btn-sm"><i class="bi bi-pencil me-1"></i>Editar</a>
                <button type="button" id="modal-delete-btn" class="btn btn-danger btn-sm"><i class="bi bi-trash me-1"></i>Eliminar</button>
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
{{-- FullCalendar v6 CDN --}}
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/locales/es.global.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('profesor-calendar');
    if (!calendarEl) return;

    var eventsUrl = '{{ route("profesor.clases.index") }}';
    var createUrl = '{{ route("profesor.clases.create") }}';
    var editUrl   = '{{ route("profesor.clases.edit", ":id") }}';
    var deleteUrl = '{{ route("profesor.clases.destroy", ":id") }}';
    var csrfToken = '{{ csrf_token() }}';

    var calendar = new FullCalendar.Calendar(calendarEl, {
        locale: 'es',
        initialView: window.innerWidth < 768 ? 'listWeek' : 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,listWeek'
        },
        buttonText: {
            today: 'Hoy',
            month: 'Mes',
            week: 'Semana',
            list: 'Lista'
        },
        height: 'auto',
        navLinks: true,
        selectable: true,
        editable: false,
        dayMaxEvents: 3,
        eventDisplay: 'block',

        events: function(info, successCallback, failureCallback) {
            fetch(eventsUrl, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                }
            })
            .then(function(response) { return response.json(); })
            .then(function(data) { successCallback(data); })
            .catch(function(err) {
                console.error('Error cargando eventos del calendario', err);
                failureCallback(err);
            });
        },

        windowResize: function(view) {
            if (window.innerWidth < 768) {
                calendar.changeView('listWeek');
            } else {
                calendar.changeView('dayGridMonth');
            }
        },

        dateClick: function(info) {
            window.location.href = createUrl + '?date=' + info.dateStr;
        },

        eventClick: function(info) {
            info.jsEvent.preventDefault();
            var event = info.event;
            var props = event.extendedProps;

            document.getElementById('modal-alumno').textContent = props.alumno || '-';
            document.getElementById('modal-cancha').textContent = props.cancha || '-';
            document.getElementById('modal-fecha').textContent = event.start ? event.start.toLocaleString('es-ES', {
                day: '2-digit', month: '2-digit', year: 'numeric',
                hour: '2-digit', minute: '2-digit'
            }) : '-';
            document.getElementById('modal-estado').textContent = props.estado || '-';

            document.getElementById('modal-edit-btn').href = editUrl.replace(':id', event.id);

            document.getElementById('modal-delete-btn').onclick = function() {
                Swal.fire({
                    title: '¿Eliminar clase?',
                    text: 'Esta acción no se puede deshacer',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar'
                }).then(function(result) {
                    if (result.isConfirmed) {
                        fetch(deleteUrl.replace(':id', event.id), {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        }).then(function(response) {
                            if (response.ok) {
                                event.remove();
                                bootstrap.Modal.getInstance(document.getElementById('eventoModal')).hide();
                                Swal.fire('Eliminada', 'La clase ha sido eliminada.', 'success').then(function() {
                                    location.reload();
                                });
                            } else {
                                Swal.fire('Error', 'No se pudo eliminar la clase.', 'error');
                            }
                        });
                    }
                });
            };

            var modal = new bootstrap.Modal(document.getElementById('eventoModal'));
            modal.show();
        }
    });

    calendar.render();

    // Confirmación SweetAlert para eliminar desde la tabla
    document.querySelectorAll('.form-delete').forEach(function(form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: '¿Eliminar clase?',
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
});
</script>
@endpush
