<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Padel Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <link rel="shortcut icon" href="img/favico.png" type="image/x-icon">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            background: #0a0a0a;
            overflow: hidden;
        }

        /* Lado izquierdo - Branding */
        .login-brand {
            flex: 1;
            background: linear-gradient(135deg, #0a0a0a 0%, #1a1d20 50%, #0d2818 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 3rem;
            position: relative;
            overflow: hidden;
        }

        /* Pelota de padel animada */
        .padel-ball {
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            width: 280px;
            height: 280px;
            border-radius: 50%;
            /* background: radial-gradient(circle at 35% 35%, #00e676, #00c853 40%, #009624 80%); */
            position: relative;
            animation: floatBall 6s ease-in-out infinite;
            box-shadow:
                0 0 60px rgba(0, 230, 118, 0.3),
                0 0 120px rgba(0, 230, 118, 0.1),
                inset -20px -20px 40px rgba(0, 0, 0, 0.3);
        }

        .ball-logo {
    width: 60%; /* Ajusta el tamaño según tu logo */
    height: auto;
    object-fit: contain;
    z-index: 2;
    /* Opacidad opcional para que se mezcle mejor con el gradiente */
    opacity: 0.9; 
}

        .padel-ball::before {
            content: '';
            position: absolute;
            top: 10%;
            left: 50%;
            transform: translateX(-50%);
            width: 70%;
            height: 80%;
            border: 3px solid rgba(255, 255, 255, 0.25);
            border-radius: 50%;
            clip-path: ellipse(35% 50% at 50% 50%);
        }

        .padel-ball::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 5%;
            width: 90%;
            height: 3px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            transform: translateY(-50%) rotate(-5deg);
        }

        @keyframes floatBall {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            25% { transform: translateY(-20px) rotate(5deg); }
            50% { transform: translateY(-8px) rotate(0deg); }
            75% { transform: translateY(-25px) rotate(-3deg); }
        }

        /* Partículas decorativas */
        .particle {
            position: absolute;
            border-radius: 50%;
            background: rgba(0, 230, 118, 0.15);
            animation: drift linear infinite;
        }

        .particle:nth-child(1) { width: 6px; height: 6px; top: 15%; left: 10%; animation-duration: 8s; }
        .particle:nth-child(2) { width: 4px; height: 4px; top: 70%; left: 20%; animation-duration: 12s; animation-delay: -2s; }
        .particle:nth-child(3) { width: 8px; height: 8px; top: 40%; left: 80%; animation-duration: 10s; animation-delay: -4s; }
        .particle:nth-child(4) { width: 5px; height: 5px; top: 85%; left: 70%; animation-duration: 9s; animation-delay: -1s; }
        .particle:nth-child(5) { width: 3px; height: 3px; top: 25%; left: 60%; animation-duration: 11s; animation-delay: -3s; }
        .particle:nth-child(6) { width: 7px; height: 7px; top: 55%; left: 15%; animation-duration: 7s; animation-delay: -5s; }

        @keyframes drift {
            0% { transform: translateY(0) translateX(0) scale(1); opacity: 0; }
            20% { opacity: 1; }
            80% { opacity: 1; }
            100% { transform: translateY(-100px) translateX(40px) scale(0.5); opacity: 0; }
        }

        /* Líneas de cancha decorativas */
        .court-lines {
            position: absolute;
            inset: 0;
            opacity: 0.04;
        }

        .court-lines::before {
            content: '';
            position: absolute;
            top: 20%;
            left: 10%;
            right: 10%;
            bottom: 20%;
            border: 2px solid #fff;
            border-radius: 4px;
        }

        .court-lines::after {
            content: '';
            position: absolute;
            top: 20%;
            left: 50%;
            width: 2px;
            height: 60%;
            background: #fff;
        }

        .brand-title {
            color: #fff;
            font-size: 2.5rem;
            font-weight: 800;
            margin-top: 2.5rem;
            letter-spacing: 3px;
            animation: fadeSlideUp 1s ease-out 0.3s both;
        }

        .brand-title span {
            color: #00e676;
        }

        .brand-subtitle {
            color: rgba(255, 255, 255, 0.5);
            font-size: 0.95rem;
            font-weight: 300;
            letter-spacing: 5px;
            text-transform: uppercase;
            margin-top: 0.5rem;
            animation: fadeSlideUp 1s ease-out 0.5s both;
        }

        .brand-features {
            margin-top: 3rem;
            animation: fadeSlideUp 1s ease-out 0.7s both;
        }

        .brand-features .feature-item {
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.85rem;
            padding: 0.4rem 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .brand-features .feature-item i {
            color: #00e676;
            font-size: 0.75rem;
        }

        @keyframes fadeSlideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Lado derecho - Formulario */
        .login-form-wrapper {
            width: 520px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 3rem;
            background: #111;
            position: relative;
        }

        .login-form-wrapper::before {
            content: '';
            position: absolute;
            left: 0;
            top: 15%;
            width: 3px;
            height: 70%;
            background: linear-gradient(to bottom, transparent, #00e676, transparent);
            border-radius: 2px;
        }

        .form-heading {
            animation: fadeSlideUp 0.8s ease-out 0.2s both;
        }

        .form-heading h2 {
            color: #fff;
            font-weight: 700;
            font-size: 1.75rem;
            margin-bottom: 0.25rem;
        }

        .form-heading p {
            color: rgba(255, 255, 255, 0.4);
            font-size: 0.9rem;
        }

        .login-form {
            margin-top: 2rem;
        }

        .form-group {
            margin-bottom: 1.25rem;
            animation: fadeSlideUp 0.8s ease-out both;
        }

        .form-group:nth-child(1) { animation-delay: 0.3s; }
        .form-group:nth-child(2) { animation-delay: 0.4s; }
        .form-group:nth-child(3) { animation-delay: 0.5s; }

        .form-group label {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.8rem;
            font-weight: 500;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin-bottom: 0.5rem;
            display: block;
        }

        .input-group-custom {
            position: relative;
        }

        .input-group-custom i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.3);
            font-size: 1.1rem;
            z-index: 2;
            transition: color 0.3s;
        }

        .input-group-custom .form-control {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #fff;
            padding: 0.8rem 1rem 0.8rem 3rem;
            border-radius: 12px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .input-group-custom .form-control::placeholder {
            color: rgba(255, 255, 255, 0.25);
        }

        .input-group-custom .form-control:focus {
            background: rgba(0, 230, 118, 0.05);
            border-color: #00e676;
            box-shadow: 0 0 0 3px rgba(0, 230, 118, 0.1);
            outline: none;
        }

        .input-group-custom .form-control:focus ~ i,
        .input-group-custom:focus-within i {
            color: #00e676;
        }

        .toggle-password {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: rgba(255, 255, 255, 0.3);
            cursor: pointer;
            z-index: 2;
            padding: 0;
            transition: color 0.3s;
        }

        .toggle-password:hover { color: #00e676; }

        .form-check-input {
            background-color: rgba(255, 255, 255, 0.1);
            border-color: rgba(255, 255, 255, 0.2);
        }

        .form-check-input:checked {
            background-color: #00e676;
            border-color: #00e676;
        }

        .form-check-label {
            color: rgba(255, 255, 255, 0.5);
            font-size: 0.85rem;
        }

        .forgot-link {
            color: #00e676;
            font-size: 0.85rem;
            text-decoration: none;
            transition: all 0.3s;
        }

        .forgot-link:hover {
            color: #69f0ae;
            text-decoration: underline;
        }

        .btn-login {
            width: 100%;
            padding: 0.85rem;
            background: linear-gradient(135deg, #00e676, #00c853);
            border: none;
            border-radius: 12px;
            color: #000;
            font-weight: 700;
            font-size: 1rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
            animation: fadeSlideUp 0.8s ease-out 0.6s both;
        }

        .btn-login::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 230, 118, 0.35);
        }

        .btn-login:hover::before {
            left: 100%;
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .register-link {
            text-align: center;
            margin-top: 1.5rem;
            animation: fadeSlideUp 0.8s ease-out 0.7s both;
        }

        .register-link span {
            color: rgba(255, 255, 255, 0.4);
            font-size: 0.85rem;
        }

        .register-link a {
            color: #00e676;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
        }

        .register-link a:hover {
            color: #69f0ae;
        }

        .alert-login {
            background: rgba(0, 230, 118, 0.1);
            border: 1px solid rgba(0, 230, 118, 0.3);
            color: #69f0ae;
            border-radius: 12px;
            font-size: 0.85rem;
        }

        .invalid-feedback {
            color: #ff5252;
            font-size: 0.8rem;
        }

        .is-invalid {
            border-color: #ff5252 !important;
        }

        /* Responsivo */
        @media (max-width: 992px) {
            body { flex-direction: column; overflow-y: auto; }
            .login-brand {
                min-height: 45vh;
                padding: 2rem;
            }
            .padel-ball { width: 160px; height: 160px; }
            .brand-title { font-size: 1.75rem; margin-top: 1.5rem; }
            .brand-subtitle { font-size: 0.75rem; }
            .brand-features { display: none; }
            .login-form-wrapper {
                width: 100%;
                padding: 2rem;
                border-radius: 24px 24px 0 0;
                margin-top: -24px;
                z-index: 10;
            }
            .login-form-wrapper::before { display: none; }
        }

        @media (max-width: 576px) {
            .login-brand { min-height: 35vh; padding: 1.5rem; }
            .padel-ball { width: 120px; height: 120px; }
            .brand-title { font-size: 1.4rem; }
            .login-form-wrapper { padding: 1.5rem; }
            .form-heading h2 { font-size: 1.4rem; }
        }
    </style>
</head>
<body>

    <!-- Lado Branding -->
    <div class="login-brand">
        <div class="court-lines"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>

        <div class="padel-ball">
    <img src="img/logo.png" alt="Logo" class="ball-logo">
</div>
        <div class="brand-title">PADEL <span>PRO</span></div>
        <div class="brand-subtitle">Sistema de Gestión</div>

        <div class="brand-features">
            <div class="feature-item"><i class="bi bi-check-circle-fill"></i> Gestión de clases y agenda</div>
            <div class="feature-item"><i class="bi bi-check-circle-fill"></i> Control de alumnos y pagos</div>
            <div class="feature-item"><i class="bi bi-check-circle-fill"></i> Reservas de pistas en tiempo real</div>
        </div>
    </div>

    <!-- Lado Formulario -->
    <div class="login-form-wrapper">
        <div class="form-heading">
            <h2>Bienvenido</h2>
            <p>Ingresa tus credenciales para acceder</p>
        </div>

        @if(session('status'))
            <div class="alert alert-login mt-3 mb-0 py-2 px-3">
                <i class="bi bi-check-circle me-1"></i>{{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="login-form">
            @csrf

            <div class="form-group">
                <label for="email">Email</label>
                <div class="input-group-custom">
                    <i class="bi bi-envelope"></i>
                    <input type="email" name="email" id="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}"
                           placeholder="tu@email.com"
                           required autofocus autocomplete="username">
                </div>
                @error('email')
                    <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Contraseña</label>
                <div class="input-group-custom">
                    <i class="bi bi-lock"></i>
                    <input type="password" name="password" id="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Tu contraseña"
                           required autocomplete="current-password">
                    <button type="button" class="toggle-password" onclick="togglePassword()">
                        <i class="bi bi-eye" id="toggleIcon"></i>
                    </button>
                </div>
                @error('password')
                    <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group d-flex justify-content-between align-items-center">
                <div class="form-check">
                    <input type="checkbox" name="remember" id="remember" class="form-check-input">
                    <label for="remember" class="form-check-label">Recordarme</label>
                </div>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="forgot-link">¿Olvidaste tu contraseña?</a>
                @endif
            </div>

            <button type="submit" class="btn-login">
                <i class="bi bi-box-arrow-in-right me-2"></i>Ingresar
            </button>
        </form>

        {{-- <div class="register-link">
            <span>¿No tienes cuenta? </span>
            <a href="{{ route('register') }}">Regístrate aquí</a>
        </div> --}}
    </div>

    <script>
        function togglePassword() {
            var input = document.getElementById('password');
            var icon = document.getElementById('toggleIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        }
    </script>
</body>
</html>
