@extends('layouts.app')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col">
        <h3 class="fw-bold mb-0">Alumnos</h3>
        <p class="text-muted">Listado de todos los alumnos del sistema</p>
    </div>
    <div class="col-auto">
        <a href="{{ route('superadmin.alumnos.create') }}" class="btn btn-success"><i class="bi bi-plus-lg me-2"></i>Nuevo Alumno</a>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Profesor</th>
                    <th>Teléfono</th>
                    <th>Estado</th>
                    <th class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
            @forelse($alumnos as $alumno)
                <tr>
                    <td>{{ $alumno->id_alumno }}</td>
                    <td>{{ $alumno->nombre }}</td>
                    <td>{{ $alumno->email }}</td>
                    <td>{{ $alumno->profesor->nombre ?? 'N/A' }}</td>
                    <td>{{ $alumno->telefono ?? '-' }}</td>
                    <td>
                        <span class="badge bg-{{ $alumno->estado === 'Activo' ? 'success' : 'danger' }}">
                            {{ $alumno->estado }}
                        </span>
                    </td>
                    <td class="text-center">
                        <a href="{{ route('superadmin.alumnos.edit', $alumno->id_alumno) }}" class="btn btn-primary btn-sm"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('superadmin.alumnos.destroy', $alumno->id_alumno) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar alumno y su usuario de acceso?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No hay alumnos registrados.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
