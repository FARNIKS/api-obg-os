<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seguimiento de Objetivos - Revisión de Medio Año</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 20px;
            color: #334155;
        }

        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            border: 1px solid #e2e8f0;
        }

        .header {
            background-color: #0284c7;
            color: #ffffff;
            padding: 25px;
            text-align: center;
        }

        .header h1 {
            margin: 0;
            font-size: 20px;
            font-weight: 600;
        }

        .body-content {
            padding: 30px 25px;
            line-height: 1.6;
        }

        .alert-box {
            background-color: #f0f9ff;
            border-left: 4px solid #0284c7;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
            font-size: 14px;
        }

        .btn-container {
            text-align: center;
            margin: 30px 0 20px 0;
        }

        .btn-primary {
            background-color: #0284c7;
            color: #ffffff !important;
            padding: 12px 28px;
            text-decoration: none;
            font-weight: bold;
            border-radius: 6px;
            display: inline-block;
            box-shadow: 0 2px 4px rgba(2, 132, 199, 0.3);
        }

        .footer {
            background-color: #f8fafc;
            padding: 15px;
            text-align: center;
            font-size: 12px;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
        }
    </style>
</head>

<body>
    <div class="email-container">
        <div class="header">
            <h1>Seguimiento de Objetivos</h1>
        </div>

        <div class="body-content">
            <p>Hola, <strong>{{ $colaboradorNombre }}</strong>,</p>

            <p>Queremos informarte que tu líder <strong>{{ $liderNombre }}</strong> ha completado la calificación y
                seguimiento de tus objetivos correspondientes a la <strong>Revisión de Medio Año (RMA)</strong>.</p>

            <div class="alert-box">
                <strong>📌 Avances y Mejoras Registradas:</strong>
                Se han añadido los estatus de avance y observaciones a tus metas. Por favor, ingresa a tu módulo de
                evaluaciones para revisar el detalle del seguimiento realizado.
            </div>

            <p>Puedes verificar tus objetivos evaluados haciendo clic en el siguiente botón:</p>

            <div class="btn-container">
                <a href="{{ $urlEvaluaciones }}" class="btn-primary" target="_blank">
                    🔍 Revisar Mis Evaluaciones
                </a>
            </div>

            <p style="font-size: 13px; color: #64748b; margin-top: 25px;">
                Si tienes dudas respecto al seguimiento asignado, te sugerimos agendar un espacio de conversación con tu
                líder.
            </p>
        </div>

        <div class="footer">
            Este es un correo automático generado por el Sistema de Evaluación de Desempeño Corporativo.
        </div>
    </div>
</body>

</html>
