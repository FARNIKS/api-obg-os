<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notificación Talento Humano</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8fafc;
            color: #334155;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 600px;
            background: #ffffff;
            margin: 0 auto;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .header {
            background-color: #0f172a;
            color: #ffffff;
            padding: 20px 25px;
            text-align: center;
        }

        .header h2 {
            margin: 0;
            font-size: 20px;
            font-weight: 600;
        }

        .content {
            padding: 25px;
            line-height: 1.6;
        }

        .details-box {
            background-color: #f1f5f9;
            border-left: 4px solid #059669;
            padding: 15px 20px;
            margin: 20px 0;
            border-radius: 0 6px 6px 0;
        }

        .details-box ul {
            margin: 10px 0 0 0;
            padding-left: 20px;
        }

        .details-box li {
            margin-bottom: 6px;
        }

        .btn-container {
            text-align: center;
            margin: 25px 0 15px 0;
        }

        .btn {
            display: inline-block;
            padding: 12px 28px;
            background-color: #059669;
            color: #ffffff !important;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            font-size: 14px;
        }

        .footer {
            background-color: #f8fafc;
            padding: 15px 25px;
            text-align: center;
            font-size: 12px;
            color: #64748b;
            border-top: 1px solid #e2e8f0;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h2 style="color: #ffffff;">Gestión de Desempeño - Talento Humano</h2>
        </div>
        <div class="content">
            <p>Estimado equipo de <strong>Talento Humano</strong>,</p>

            <p>Se ha completado el proceso de evaluación de desempeño de un colaborador. A continuación, se presentan
                los detalles principales:</p>

            <div class="details-box">
                <strong>📋 Información del Colaborador:</strong>
                <ul>
                    <li><strong>Colaborador:</strong> {{ $nombreUsuario }}</li>
                    <li><strong>Cargo:</strong> {{ $puestoUsuario }}</li>
                    <li><strong>Líder Evalaudor:</strong> {{ $nombreLider }}</li>
                    <li><strong>Período Evalaudor:</strong> Del {{ $fInicio }} al {{ $fFin }}</li>
                </ul>
            </div>

            <div class="btn-container">
                <a href="{{ env('FRONTEND_URL', 'http://localhost:5173') }}" class="btn" target="_blank">
                    Ir al Panel Administrativo
                </a>
            </div>

            <p style="font-size: 13px; color: #475569;">
                <em><strong>Nota:</strong> Se adjuntan a este correo los documentos y evidencias vinculadas al registro
                    del proceso.</em>
            </p>
        </div>
        <div class="footer">
            Este es un correo automático puramente informativo enviado por el Sistema de Gestión de Desempeño.
        </div>
    </div>
</body>

</html>
