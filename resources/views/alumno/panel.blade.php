@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col">
        <h3 class="fw-bold mb-0">Panel del Alumno</h3>
        <p class="text-muted">Tu espacio personal</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="avatar me-3"><i class="bi bi-calendar3"></i></div>
                    <h5 class="card-title mb-0">Mis Clases</h5>
                </div>
                <p class="text-muted small">Ver tu agenda de clases programadas.</p>
                <a href="{{ route('alumno.agenda') }}" class="btn btn-success btn-sm w-100">Ver Agenda</a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="avatar me-3"><i class="bi bi-clock-history"></i></div>
                    <h5 class="card-title mb-0">Historial</h5>
                </div>
                <p class="text-muted small">Ver tu historial de clases pasadas y estados.</p>
                <a href="{{ route('alumno.agenda') }}" class="btn btn-outline-secondary btn-sm w-100">Ver Historial</a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="avatar me-3"><i class="bi bi-person-circle"></i></div>
                    <h5 class="card-title mb-0">Mi Perfil</h5>
                </div>
                <p class="text-muted small">Actualizar tu información personal.</p>
                <a href="{{ route('profile.edit') }}" class="btn btn-primary btn-sm w-100">Editar Perfil</a>
            </div>
        </div>
    </div>
</div>
@endsection
