@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col">
        <h3 class="fw-bold mb-0">Panel SuperAdmin</h3>
        <p class="text-muted">Gestión general del sistema</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="avatar me-3"><i class="bi bi-people"></i></div>
                    <h5 class="card-title mb-0">Profesores</h5>
                </div>
                <p class="text-muted small">Administrar profesores del sistema.</p>
                <a href="{{ route('superadmin.profesores.index') }}" class="btn btn-primary btn-sm w-100">Ver Profesores</a>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="avatar me-3"><i class="bi bi-credit-card"></i></div>
                    <h5 class="card-title mb-0">Suscripciones</h5>
                </div>
                <p class="text-muted small">Administrar suscripciones de profesores.</p>
                <a href="{{ route('superadmin.suscripciones.index') }}" class="btn btn-success btn-sm w-100">Ver Suscripciones</a>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="avatar me-3"><i class="bi bi-cash-stack"></i></div>
                    <h5 class="card-title mb-0">Movimientos</h5>
                </div>
                <p class="text-muted small">Ingresos y egresos del sistema.</p>
                <a href="{{ route('superadmin.movimientos.index') }}" class="btn btn-warning btn-sm w-100">Ver Movimientos</a>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="avatar me-3"><i class="bi bi-shield-lock"></i></div>
                    <h5 class="card-title mb-0">Roles</h5>
                </div>
                <p class="text-muted small">Asignar roles a usuarios.</p>
                <a href="{{ route('superadmin.roles.index') }}" class="btn btn-info btn-sm w-100">Ver Roles</a>
            </div>
        </div>
    </div>
</div>
@endsection
