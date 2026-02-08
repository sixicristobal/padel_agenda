@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col">
        <h3 class="fw-bold mb-0">Panel del Profesor</h3>
        <p class="text-muted">Gestiona tus clases y alumnos</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="avatar me-3"><i class="bi bi-calendar3"></i></div>
                    <h5 class="card-title mb-0">Agenda de Clases</h5>
                </div>
                <p class="text-muted small">Ver y gestionar tu agenda de clases.</p>
                <a href="{{ route('profesor.clases.index') }}" class="btn btn-success btn-sm w-100">Ver Agenda</a>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="avatar me-3"><i class="bi bi-people"></i></div>
                    <h5 class="card-title mb-0">Gestión de Alumnos</h5>
                </div>
                <p class="text-muted small">Administrar tus alumnos.</p>
                <a href="{{ route('profesor.alumnos.index') }}" class="btn btn-primary btn-sm w-100">Ver Alumnos</a>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="avatar me-3"><i class="bi bi-cash-stack"></i></div>
                    <h5 class="card-title mb-0">Ingresos / Egresos</h5>
                </div>
                <p class="text-muted small">Control financiero de tu actividad.</p>
                <a href="{{ route('profesor.movimientos.index') }}" class="btn btn-warning btn-sm w-100">Ver Movimientos</a>
            </div>
        </div>
    </div>
</div>
@endsection
