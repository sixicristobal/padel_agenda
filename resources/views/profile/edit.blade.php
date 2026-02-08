@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col">
        <h3 class="fw-bold mb-0">Mi Perfil</h3>
        <p class="text-muted">Gestiona tu información personal</p>
    </div>
</div>

{{-- Información del perfil --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white border-bottom py-3">
        <h6 class="mb-0 fw-bold">Información de la cuenta</h6>
    </div>
    <div class="card-body p-4">
        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PATCH')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="name" class="form-label">Nombre</label>
                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $user->name) }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email', $user->email) }}" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- Sección exclusiva del profesor: Complejo y Pista --}}
            @if($profesor)
            <hr class="my-3">
            <h6 class="fw-bold mb-3"><i class="bi bi-building me-2"></i>Datos del Profesor</h6>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="nombre_complejo" class="form-label">Complejo Deportivo</label>
                    <input type="text" name="nombre_complejo" id="nombre_complejo"
                           class="form-control @error('nombre_complejo') is-invalid @enderror"
                           value="{{ old('nombre_complejo', $profesor->nombre_complejo) }}"
                           placeholder="Ej: Club Padel Norte">
                    @error('nombre_complejo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">El complejo deportivo donde impartes clases habitualmente.</div>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="id_cancha_default" class="form-label">Pista por Defecto</label>
                    <select name="id_cancha_default" id="id_cancha_default"
                            class="form-select @error('id_cancha_default') is-invalid @enderror">
                        <option value="">Sin pista por defecto</option>
                        @foreach($canchas as $cancha)
                            <option value="{{ $cancha->id_cancha }}"
                                {{ old('id_cancha_default', $profesor->id_cancha_default) == $cancha->id_cancha ? 'selected' : '' }}>
                                {{ $cancha->nombre_complejo }} - ₲ {{ number_format($cancha->precio_alquiler_hora, 0, ',', '.') }}/h
                            </option>
                        @endforeach
                    </select>
                    @error('id_cancha_default')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">Se preseleccionará esta pista al crear nuevas clases.</div>
                </div>
            </div>

            {{-- Info actual del profesor --}}
            @if($profesor->nombre_complejo || $profesor->canchaDefault)
            <div class="alert alert-light border mt-2">
                <div class="row">
                    @if($profesor->nombre_complejo)
                    <div class="col-md-6">
                        <small class="text-muted d-block">Complejo actual</small>
                        <span class="fw-medium"><i class="bi bi-building me-1 text-success"></i>{{ $profesor->nombre_complejo }}</span>
                    </div>
                    @endif
                    @if($profesor->canchaDefault)
                    <div class="col-md-6">
                        <small class="text-muted d-block">Pista por defecto</small>
                        <span class="fw-medium"><i class="bi bi-pin-map me-1 text-success"></i>{{ $profesor->canchaDefault->nombre_complejo }}</span>
                    </div>
                    @endif
                </div>
            </div>
            @endif
            @endif

            <div class="mt-3">
                <button class="btn btn-success"><i class="bi bi-check-lg me-1"></i>Guardar Cambios</button>
            </div>
        </form>
    </div>
</div>

{{-- Cambiar contraseña --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white border-bottom py-3">
        <h6 class="mb-0 fw-bold">Cambiar Contraseña</h6>
    </div>
    <div class="card-body p-4">
        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="current_password" class="form-label">Contraseña actual</label>
                    <input type="password" name="current_password" id="current_password"
                           class="form-control @error('current_password', 'updatePassword') is-invalid @enderror" required>
                    @error('current_password', 'updatePassword')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label for="password" class="form-label">Nueva contraseña</label>
                    <input type="password" name="password" id="password"
                           class="form-control @error('password', 'updatePassword') is-invalid @enderror" required>
                    @error('password', 'updatePassword')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label for="password_confirmation" class="form-label">Confirmar contraseña</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
                </div>
            </div>
            <button class="btn btn-primary"><i class="bi bi-lock me-1"></i>Actualizar Contraseña</button>
        </form>
    </div>
</div>

{{-- Eliminar cuenta --}}
<div class="card border-0 shadow-sm border-danger">
    <div class="card-header bg-white border-bottom py-3">
        <h6 class="mb-0 fw-bold text-danger">Zona de peligro</h6>
    </div>
    <div class="card-body p-4">
        <p class="text-muted small mb-3">Una vez eliminada tu cuenta, todos los datos se perderán permanentemente.</p>
        <button class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteAccountModal">
            <i class="bi bi-trash me-1"></i>Eliminar mi cuenta
        </button>
    </div>
</div>

{{-- Modal eliminar cuenta --}}
<div class="modal fade" id="deleteAccountModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="{{ route('profile.destroy') }}">
                @csrf
                @method('DELETE')
                <div class="modal-header">
                    <h5 class="modal-title fw-bold text-danger">Eliminar Cuenta</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted">Esta acción es irreversible. Ingresa tu contraseña para confirmar.</p>
                    <div class="mb-3">
                        <label for="delete_password" class="form-label">Contraseña</label>
                        <input type="password" name="password" id="delete_password" class="form-control" required placeholder="Tu contraseña actual">
                        @if($errors->userDeletion->has('password'))
                            <div class="text-danger small mt-1">{{ $errors->userDeletion->first('password') }}</div>
                        @endif
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-danger btn-sm"><i class="bi bi-trash me-1"></i>Eliminar Cuenta</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@if($errors->userDeletion->isNotEmpty())
<script>
    document.addEventListener('DOMContentLoaded', function() {
        new bootstrap.Modal(document.getElementById('deleteAccountModal')).show();
    });
</script>
@endif
@endpush
