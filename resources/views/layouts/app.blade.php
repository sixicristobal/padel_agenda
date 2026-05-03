<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Padel Pro') }}</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Poppins Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Custom Style -->
    <link rel="stylesheet" href="{{ asset('css/estilo.css') }}">
</head>
<body>

<div class="d-flex" id="wrapper">
    <!-- Sidebar -->
    <div id="sidebar-wrapper">
        <div class="sidebar-heading text-white fw-bold">
            <i class="bi bi-circle-fill text-success me-2"></i>PADEL PRO
        </div>
        <div class="list-group list-group-flush">
            @role('superAdmin')
                <a href="{{ route('superadmin.panel') }}" class="list-group-item {{ request()->routeIs('superadmin.panel') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2 me-3"></i>Panel Admin
                </a>
                <a href="{{ route('superadmin.profesores.index') }}" class="list-group-item {{ request()->routeIs('superadmin.profesores.*') ? 'active' : '' }}">
                    <i class="bi bi-person-badge me-3"></i>Profesores
                </a>
                <a href="{{ route('superadmin.alumnos.index') }}" class="list-group-item {{ request()->routeIs('superadmin.alumnos.*') ? 'active' : '' }}">
                    <i class="bi bi-people me-3"></i>Alumnos
                </a>
                <a href="{{ route('superadmin.suscripciones.index') }}" class="list-group-item {{ request()->routeIs('superadmin.suscripciones.*') ? 'active' : '' }}">
                    <i class="bi bi-credit-card me-3"></i>Suscripciones
                </a>
                <a href="{{ route('superadmin.movimientos.index') }}" class="list-group-item {{ request()->routeIs('superadmin.movimientos.*') ? 'active' : '' }}">
                    <i class="bi bi-cash-stack me-3"></i>Movimientos
                </a>
                <a href="{{ route('superadmin.roles.index') }}" class="list-group-item {{ request()->routeIs('superadmin.roles.*') ? 'active' : '' }}">
                    <i class="bi bi-shield-lock me-3"></i>Roles
                </a>
            @endrole

            @role('profesor')
                <a href="{{ route('profesor.panel') }}" class="list-group-item {{ request()->routeIs('profesor.panel') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2 me-3"></i>Mi Panel
                </a>
                <a href="{{ route('profesor.clases.index') }}" class="list-group-item {{ request()->routeIs('profesor.clases.*') || request()->routeIs('profesor.agenda') ? 'active' : '' }}">
                    <i class="bi bi-calendar3 me-3"></i>Agenda
                </a>
                <a href="{{ route('profesor.alumnos.index') }}" class="list-group-item {{ request()->routeIs('profesor.alumnos.*') ? 'active' : '' }}">
                    <i class="bi bi-people me-3"></i>Alumnos
                </a>
                <a href="{{ route('profesor.canchas.index') }}" class="list-group-item {{ request()->routeIs('profesor.canchas.*') ? 'active' : '' }}">
                    <i class="bi bi-pin-map me-3"></i>Pistas
                </a>
                <a href="{{ route('profesor.movimientos.index') }}" class="list-group-item {{ request()->routeIs('profesor.movimientos.*') ? 'active' : '' }}">
                    <i class="bi bi-cash-stack me-3"></i>Ingresos / Egresos
                </a>
            @endrole

            @role('alumno')
                <a href="{{ route('alumno.panel') }}" class="list-group-item {{ request()->routeIs('alumno.panel') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2 me-3"></i>Mi Panel
                </a>
                <a href="{{ route('alumno.agenda') }}" class="list-group-item {{ request()->routeIs('alumno.agenda*') ? 'active' : '' }}">
                    <i class="bi bi-calendar3 me-3"></i>Mi Agenda
                </a>
            @endrole

            <!-- Perfil y Logout (todos los roles) -->
            <hr class="border-secondary mx-3 my-2">
            <a href="{{ route('profile.edit') }}" class="list-group-item">
                <i class="bi bi-person-circle me-3"></i>Mi Perfil
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <a href="{{ route('logout') }}" class="list-group-item" onclick="event.preventDefault(); this.closest('form').submit();">
                    <i class="bi bi-box-arrow-left me-3"></i>Cerrar Sesión
                </a>
            </form>
        </div>
    </div>

    <!-- Content -->
    <div id="page-content-wrapper">
        <!-- Top Navbar -->
        <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom px-4 py-3">
            <button class="btn btn-light border" id="menu-toggle"><i class="bi bi-list"></i></button>
            <div class="ms-auto d-flex align-items-center">
                <div class="text-end me-3 d-none d-md-block" id="server-clock">
                    <p class="mb-0 fw-bold" style="font-size: 1.1rem;" id="clock-time">--:--</p>
                    <p class="mb-0 text-muted" style="font-size: 10px;" id="clock-date">--/--/----</p>
                </div>
                <div class="vr mx-3 d-none d-md-block" style="height:30px;opacity:0.2;"></div>
                <div class="text-end me-3">
                    <p class="mb-0 small fw-bold">{{ Auth::user()->name }}</p>
                    <p class="mb-0 text-muted" style="font-size: 11px;">{{ ucfirst(Auth::user()->getRoleNames()->first() ?? 'Usuario') }}</p>
                </div>
                <div class="avatar">{{ strtoupper(substr(Auth::user()->name, 0, 2)) }}</div>
            </div>
        </nav>

        <!-- Page Content -->
        <div class="container-fluid p-4">
            @if(session('status'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('status') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{ $slot ?? '' }}
            @yield('content')
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.getElementById('menu-toggle')?.addEventListener('click', () => {
        document.getElementById('wrapper').classList.toggle('toggled');
    });

    // === Reloj del servidor (Paraguay) ===
    (function() {
        var serverOffset = null;
        var clockTime = document.getElementById('clock-time');
        var clockDate = document.getElementById('clock-date');

        function fetchServerTime() {
            fetch('{{ route("server.time") }}', {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(function(r) { return r.json(); })
            .then(function(data) {
                var serverNow = new Date(data.datetime);
                serverOffset = serverNow.getTime() - Date.now();
            })
            .catch(function() {});
        }

        function updateClock() {
            var now = serverOffset !== null ? new Date(Date.now() + serverOffset) : new Date();
            var h = String(now.getHours()).padStart(2, '0');
            var m = String(now.getMinutes()).padStart(2, '0');
            var s = String(now.getSeconds()).padStart(2, '0');
            if (clockTime) clockTime.textContent = h + ':' + m + ':' + s;
            if (clockDate) {
                var d = String(now.getDate()).padStart(2, '0');
                var mo = String(now.getMonth() + 1).padStart(2, '0');
                clockDate.textContent = d + '/' + mo + '/' + now.getFullYear();
            }
        }

        fetchServerTime();
        setInterval(updateClock, 1000);
        setInterval(fetchServerTime, 300000); // Re-sync cada 5 min
        updateClock();
    })();

    // === Formateo de montos con separador de miles ===
    (function() {
        function formatNumber(value) {
            var num = String(value).replace(/\D/g, '');
            if (!num) return '';
            return Number(num).toLocaleString('es-PY');
        }

        function getRawNumber(value) {
            return String(value).replace(/\D/g, '');
        }

        function initGuaraniInputs() {
            document.querySelectorAll('.input-guarani').forEach(function(display) {
                var hiddenId = display.id.replace('_display', '');
                var hidden = document.getElementById(hiddenId);
                if (!hidden) return;

                // Formatear valor inicial
                if (display.value) {
                    var raw = getRawNumber(display.value);
                    hidden.value = raw;
                    display.value = formatNumber(raw);
                }

                display.addEventListener('input', function() {
                    var raw = getRawNumber(this.value);
                    hidden.value = raw;
                    var pos = this.selectionStart;
                    var oldLen = this.value.length;
                    this.value = formatNumber(raw);
                    var newLen = this.value.length;
                    var newPos = pos + (newLen - oldLen);
                    this.setSelectionRange(newPos, newPos);
                });
            });
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initGuaraniInputs);
        } else {
            initGuaraniInputs();
        }
    })();
</script>
@yield('scripts')
@stack('scripts')

</body>
</html>




U5ZHKkkodj

