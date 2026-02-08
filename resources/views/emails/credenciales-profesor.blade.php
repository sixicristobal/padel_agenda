<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f5f5f5; margin: 0; padding: 20px;">
    <div style="max-width: 500px; margin: 0 auto; background: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
        <div style="background-color: #1a1d20; padding: 24px; text-align: center;">
            <h1 style="color: #00e676; margin: 0; font-size: 24px;">PADEL PRO</h1>
            <p style="color: #adb5bd; margin: 4px 0 0; font-size: 14px;">Plataforma de gestión de clases</p>
        </div>
        <div style="padding: 24px;">
            <h2 style="color: #1a1d20; margin-top: 0;">Hola {{ $nombre }},</h2>
            <p style="color: #555;">Se ha creado tu cuenta de profesor en <strong>PADEL PRO</strong>. A continuación tus credenciales de acceso:</p>

            <div style="background-color: #f8f9fa; border-left: 4px solid #00e676; padding: 16px; margin: 20px 0; border-radius: 4px;">
                <p style="margin: 0 0 8px;"><strong>Email:</strong> {{ $email }}</p>
                <p style="margin: 0;"><strong>Contraseña:</strong> {{ $password }}</p>
            </div>

            <p style="color: #555;">Te recomendamos cambiar tu contraseña una vez que inicies sesión por primera vez.</p>

            <p style="color: #999; font-size: 12px; margin-top: 24px;">Este es un correo automático, por favor no respondas a este mensaje.</p>
        </div>
    </div>
</body>
</html>
