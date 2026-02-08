<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Contraseña - Padel Pro</title>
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

        .reset-card {
            width: 100%;
            max-width: 460px;
            background: #111;
            border-radius: 20px;
            padding: 2.5rem;
            position: relative;
            z-index: 1;
            border: 1px solid rgba(255,255,255,0.05);
            animation: fadeSlideUp 0.8s ease-out;
        }

        .reset-card::before {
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

        .brand-header .lock-icon {
            width: 55px;
            height: 55px;
            border-radius: 50%;
            background: rgba(0, 230, 118, 0.1);
            margin: 0 auto 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: floatSmall 4s ease-in-out infinite;
        }

        .brand-header .lock-icon i {
            color: #00e676;
            font-size: 1.5rem;
        }

        @keyframes floatSmall {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-6px); }
        }

        .brand-header h2 { color: #fff; font-weight: 700; font-size: 1.4rem; }
        .brand-header p { color: rgba(255,255,255,0.4); font-size: 0.85rem; line-height: 1.5; margin-top: 0.5rem; }

        .form-group { margin-bottom: 1.25rem; }

        .form-group label {
            color: rgba(255,255,255,0.7);
            font-size: 0.78rem;
            font-weight: 500;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin-bottom: 0.4rem;
            display: block;
        }

        .input-group-custom { position: relative; }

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
            padding: 0.75rem 1rem 0.75rem 2.75rem;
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

        .btn-reset {
            width: 100%;
            padding: 0.8rem;
            background: linear-gradient(135deg, #00e676, #00c853);
            border: none;
            border-radius: 12px;
            color: #000;
            font-weight: 700;
            font-size: 0.9rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-reset::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
        }

        .btn-reset:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 230, 118, 0.35);
        }

        .btn-reset:hover::before { left: 100%; }

        .back-link {
            text-align: center;
            margin-top: 1.25rem;
        }

        .back-link a {
            color: rgba(255,255,255,0.5);
            text-decoration: none;
            font-size: 0.85rem;
            transition: color 0.3s;
        }

        .back-link a:hover { color: #00e676; }

        .alert-success-custom {
            background: rgba(0, 230, 118, 0.1);
            border: 1px solid rgba(0, 230, 118, 0.3);
            color: #69f0ae;
            border-radius: 10px;
            font-size: 0.85rem;
            padding: 0.75rem 1rem;
            margin-bottom: 1rem;
        }

        .invalid-feedback { color: #ff5252; font-size: 0.78rem; }
        .is-invalid { border-color: #ff5252 !important; }

        @media (max-width: 576px) {
            .reset-card { margin: 1rem; padding: 1.75rem; }
        }
    </style>
</head>
<body>

<div class="reset-card">
    <div class="brand-header">
        <div class="lock-icon"><i class="bi bi-shield-lock"></i></div>
        <h2>Recuperar Contraseña</h2>
        <p>Ingresa tu email y te enviaremos un enlace para restablecer tu contraseña.</p>
    </div>

    @if(session('status'))
        <div class="alert-success-custom">
            <i class="bi bi-check-circle me-1"></i>{{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="form-group">
            <label for="email">Email</label>
            <div class="input-group-custom">
                <i class="bi bi-envelope"></i>
                <input type="email" name="email" id="email"
                       class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email') }}" placeholder="tu@email.com" required autofocus>
            </div>
            @error('email')
                <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn-reset">
            <i class="bi bi-send me-2"></i>Enviar Enlace
        </button>
    </form>

    <div class="back-link">
        <a href="{{ route('login') }}"><i class="bi bi-arrow-left me-1"></i>Volver al inicio de sesión</a>
    </div>
</div>

</body>
</html>
