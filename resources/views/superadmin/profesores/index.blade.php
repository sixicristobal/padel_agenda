@extends('layouts.app')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col">
        <h3 class="fw-bold mb-0">Profesores</h3>
        <p class="text-muted">Listado de profesores del sistema</p>
    </div>
    <div class="col-auto">
        <a href="{{ route('superadmin.profesores.create') }}" class="btn btn-success"><i class="bi bi-plus-lg me-2"></i>Nuevo Profesor</a>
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
                    <th class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
            @forelse($profesores as $profesor)
                <tr>
                    <td>{{ $profesor->id_profesor }}</td>
                    <td>{{ $profesor->nombre }}</td>
                    <td>{{ $profesor->email }}</td>
                    <td class="text-center">
                        <a href="{{ route('superadmin.profesores.edit', $profesor->id_profesor) }}" class="btn btn-primary btn-sm"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('superadmin.profesores.destroy', $profesor->id_profesor) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar profesor?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted py-4">No hay profesores registrados.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
