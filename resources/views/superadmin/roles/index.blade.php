@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col">
        <h3 class="fw-bold mb-0">Gestión de Roles</h3>
        <p class="text-muted">Asignar roles a usuarios del sistema</p>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('superadmin.roles.assign') }}" method="POST">
            @csrf
            <div class="row align-items-end">
                <div class="col-md-5 mb-3">
                    <label for="user_id" class="form-label">Usuario</label>
                    <select name="user_id" id="user_id" class="form-select" required>
                        <option value="">Seleccione usuario</option>
                        @foreach($usuarios as $usuario)
                            <option value="{{ $usuario->id }}">{{ $usuario->name }} ({{ $usuario->email }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-5 mb-3">
                    <label for="role" class="form-label">Rol</label>
                    <select name="role" id="role" class="form-select" required>
                        <option value="">Seleccione rol</option>
                        @foreach($roles as $rol)
                            <option value="{{ $rol->name }}">{{ ucfirst($rol->name) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 mb-3">
                    <button class="btn btn-success w-100"><i class="bi bi-check-lg me-1"></i>Asignar</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
