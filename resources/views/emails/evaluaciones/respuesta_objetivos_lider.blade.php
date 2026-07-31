<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Desempeño</title>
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

        .badge-aprobado {
            display: inline-block;
            background-color: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
            padding: 6px 12px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 14px;
        }

        .badge-rechazado {
            display: inline-block;
            background-color: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
            padding: 6px 12px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 14px;
        }

        .box-comentarios {
            background-color: #f1f5f9;
            border-left: 4px solid #ef4444;
            padding: 15px 20px;
            margin: 20px 0;
            border-radius: 0 6px 6px 0;
        }

        .btn-container {
            text-align: center;
            margin: 25px 0 15px 0;
        }

        .btn {
            display: inline-block;
            padding: 12px 28px;
            background-color: #2563eb;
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
            <h2>Gestión de Desempeño</h2>
        </div>
        <div class="content">
            <p>Estimado/a <strong>{{ $nombreLider }}</strong>,</p>

            <p>Te informamos que <strong>{{ $nombreUsuario }}</strong> ha dado respuesta a la propuesta de objetivos
                para el ciclo de evaluación comprendido
                <strong>del {{ optional($evaluacion->FINICIO)?->format('d/m/Y') ?? $evaluacion->FINICIO }} al
                    {{ optional($evaluacion->FFIN)?->format('d/m/Y') ?? $evaluacion->FFIN }}</strong>.
            </p>

            <p><strong>Estado de la revisión:</strong>
                @if ($accion === 'aprobar')
                    <span class="badge-aprobado">APROBADO POR EL USUARIO</span>
                @else
                    <span class="badge-rechazado">RECHAZADO POR EL USUARIO</span>
                @endif
            </p>

            @if ($accion === 'aprobar')
                <p>El colaborador ha aceptado los objetivos planteados, por lo que el plan ha quedado formalmente
                    establecido para dar inicio a su seguimiento.</p>
            @else
                <p>El colaborador ha indicado que la propuesta requiere modificaciones. A continuación, se detallan las
                    observaciones:</p>

                @if (!empty($comentarios))
                    <div class="box-comentarios">
                        <strong>📌 Motivo / Observaciones:</strong>
                        <p style="margin: 8px 0 0 0; color: #334155;">{{ $comentarios }}</p>
                    </div>
                @endif
            @endif

            <div class="btn-container">
                <a href="{{ env('FRONTEND_URL', 'http://localhost:5173') }}" class="btn" target="_blank">
                    Ingresar a la Plataforma
                </a>
            </div>

            <p style="font-size: 13px; color: #475569; margin-top: 25px;">
                <em><strong>Nota:</strong> Puedes acceder al sistema para consultar el detalle completo o gestionar los
                    cambios necesarios.</em>
            </p>
        </div>
        <div class="footer">
            Este es un correo automático puramente informativo. Por favor no responda a este mensaje.
        </div>
    </div>
</body>

</html>
