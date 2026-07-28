<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            color: #333;
            padding: 20px;
        }

        .card {
            background: #ffffff;
            padding: 30px;
            border-radius: 8px;
            max-width: 500px;
            margin: 0 auto;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .btn {
            display: inline-block;
            padding: 12px 24px;
            background-color: #0284c7;
            color: #ffffff !important;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            margin-top: 20px;
        }

        .footer {
            margin-top: 25px;
            font-size: 0.8rem;
            color: #6b7280;
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="card">
        <h2>Hola, {{ $usuarioNombre }}</h2>
        <p>Hemos recibido una solicitud para restablecer la contraseña de tu cuenta externa.</p>
        <p>Haz clic en el siguiente botón para continuar. Este enlace expira en 30 minutos:</p>
        <div style="text-align: center;">
            <a href="{{ $resetUrl }}" class="btn">Restablecer Contraseña</a>
        </div>
        <p style="margin-top: 25px; font-size: 0.85rem;">Si no realizaste esta solicitud, puedes ignorar este mensaje de
            forma segura.</p>
        <div class="footer">
            &copy; {{ date('Y') }} OB Group. Todos los derechos reservados.
        </div>
    </div>
</body>

</html>
