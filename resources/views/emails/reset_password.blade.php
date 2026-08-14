<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f2f5;
            color: #374151;
            padding: 40px 20px;
            margin: 0;
        }

        .card {
            background: #ffffff;
            padding: 40px;
            border-radius: 12px;
            max-width: 500px;
            margin: 0 auto;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            border-top: 5px solid #0284c7;
        }

        h2 {
            color: #111827;
            margin-top: 0;
        }

        p {
            line-height: 1.6;
        }

        .btn {
            display: inline-block;
            padding: 14px 28px;
            background-color: #0284c7;
            color: #ffffff !important;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            margin: 25px 0;
            transition: background-color 0.3s;
        }

        .btn:hover {
            background-color: #0369a1;
        }

        .footer {
            margin-top: 35px;
            font-size: 0.8rem;
            color: #9ca3af;
            text-align: center;
            border-top: 1px solid #e5e7eb;
            padding-top: 20px;
        }

        .link-fallback {
            word-break: break-all;
            color: #0284c7;
            font-size: 0.8rem;
            margin-top: 15px;
        }
    </style>
</head>

<body>
    <div class="card">
        <h2>Solicitud de cambio de contraseña</h2>
        <p>Hola <strong>{{ $usuarioNombre }}</strong>,</p>
        <p>Hemos recibido una solicitud para restablecer la contraseña de tu cuenta. Si fuiste tú, haz clic en el botón
            de abajo para continuar:</p>

        <div style="text-align: center;">
            <a href="{{ $resetUrl }}" class="btn">Restablecer mi contraseña</a>
        </div>

        <p style="font-size: 0.9rem;">Este enlace expirará en <strong>10 minutos</strong> por razones de seguridad.</p>
        <p style="font-size: 0.85rem; color: #6b7280;">Si no realizaste esta solicitud, por favor ignora este correo. Tu
            cuenta permanecerá segura.</p>

        <div class="footer">
            <p>&copy; {{ date('Y') }} OB Group. Todos los derechos reservados.</p>
        </div>
    </div>
</body>

</html>
