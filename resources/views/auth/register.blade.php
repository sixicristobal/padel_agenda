<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Padel Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #0a0a0a;
            position: relative;
            overflow: hidden;
        }

        /* Fondo animado */
        body::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle at 30% 70%, rgba(0, 230, 118, 0.06) 0%, transparent 50%),
                        radial-gradient(circle at 70% 30%, rgba(0, 200, 83, 0.04) 0%, transparent 50%);
            animation: bgPulse 8s ease-in-out infinite;
        }

        @keyframes bgPulse {
            0%, 100% { transform: translate(0, 0); }
            50% { transform: translate(-2%, 2%); }
        }

        @keyframes fadeSlideUp {
            from { opacity: 0; transform: translateY(25px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .register-card {
            width: 100%;
            max-width: 500px;
            background: #111;
            border-radius: 20px;
            padding: 2.5rem;
            position: relative;
            z-index: 1;
            border: 1px solid rgba(255,255,255,0.05);
            animation: fadeSlideUp 0.8s ease-out;
        }

        .register-card::before {
            content: '';
            position: absolute;
            top: -1px;
            left: 20%;
            width: 60%;
            height: 3px;
            background: linear-gradient(90deg, transparent, #00e676, transparent);
            border-radius: 2px;
        }

        .brand-header {
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .brand-header .ball-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: radial-gradient(circle at 35% 35%, #00e676, #009624);
            margin: 0 auto 1rem;
            box-shadow: 0 0 30px rgba(0, 230, 118, 0.25);
            animation: floatSmall 4s ease-in-out infinite;
        }

        @keyframes floatSmall {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-6px); }
        }

        .brand-header h2 {
            color: #fff;
            font-weight: 700;
            font-size: 1.5rem;
        }

        .brand-header h2 span { color: #00e676; }

        .brand-header p {
            color: rgba(255,255,255,0.4);
            font-size: 0.85rem;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-group label {
            color: rgba(255,255,255,0.7);
            font-size: 0.78rem;
            font-weight: 500;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin-bottom: 0.4rem;
            display: block;
        }

        .input-group-custom {
            position: relative;
        }

        .input-group-custom i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255,255,255,0.3);
            font-size: 1rem;
            z-index: 2;
            transition: color 0.3s;
        }

        .input-group-custom .form-control {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            color: #fff;
            padding: 0.7rem 1rem 0.7rem 2.75rem;
            border-radius: 10px;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .input-group-custom .form-control::placeholder { color: rgba(255,255,255,0.25); }

        .input-group-custom .form-control:focus {
            background: rgba(0, 230, 118, 0.05);
            border-color: #00e676;
            box-shadow: 0 0 0 3px rgba(0, 230, 118, 0.1);
            outline: none;
        }

        .input-group-custom:focus-within i { color: #00e676; }

        .btn-register {
            width: 100%;
            padding: 0.8rem;
            background: linear-gradient(135deg, #00e676, #00c853);
            border: none;
            border-radius: 12px;
            color: #000;
            font-weight: 700;
            font-size: 0.95rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
            margin-top: 0.5rem;
        }

        .btn-register::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 230, 118, 0.35);
        }

        .btn-register:hover::before { left: 100%; }

        .login-link {
            text-align: center;
            margin-top: 1.25rem;
        }

        .login-link span { color: rgba(255,255,255,0.4); font-size: 0.85rem; }
        .login-link a { color: #00e676; text-decoration: none; font-weight: 600; transition: color 0.3s; }
        .login-link a:hover { color: #69f0ae; }

        .invalid-feedback { color: #ff5252; font-size: 0.78rem; }
        .is-invalid { border-color: #ff5252 !important; }

        @media (max-width: 576px) {
            .register-card { margin: 1rem; padding: 1.75rem; }
        }
    </style>
</head>
<body>

<div class="register-card">
    <div class="brand-header">
        <div class="ball-icon"></div>
        <h2>PADEL <span>PRO</span></h2>
        <p>Crea tu cuenta para comenzar</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="form-group">
            <label for="name">Nombre completo</label>
            <div class="input-group-custom">
                <i class="bi bi-person"></i>
                <input type="text" name="name" id="name"
                       class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name') }}" placeholder="Tu nombre" required autofocus>
            </div>
            @error('name')
                <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <div class="input-group-custom">
                <i class="bi bi-envelope"></i>
                <input type="email" name="email" id="email"
                       class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email') }}" placeholder="tu@email.com" required>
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
                       placeholder="Mínimo 8 caracteres" required>
            </div>
            @error('password')
                <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation">Confirmar contraseña</label>
            <div class="input-group-custom">
                <i class="bi bi-lock-fill"></i>
                <input type="password" name="password_confirmation" id="password_confirmation"
                       class="form-control" placeholder="Repite tu contraseña" required>
            </div>
        </div>

        <button type="submit" class="btn-register">
            <i class="bi bi-person-plus me-2"></i>Crear Cuenta
        </button>
    </form>

    <div class="login-link">
        <span>¿Ya tienes cuenta? </span>
        <a href="{{ route('login') }}">Inicia sesión</a>
    </div>
</div>

</body>
</html>
