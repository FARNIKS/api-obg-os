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

        .instruction-box {
            background-color: #f1f5f9;
            border-left: 4px solid #2563eb;
            padding: 15px 20px;
            margin: 20px 0;
            border-radius: 0 6px 6px 0;
        }

        .instruction-box ul {
            margin: 5px 0 10px 0;
            padding-left: 20px;
        }

        .instruction-box ol {
            margin: 10px 0 0 0;
            padding-left: 20px;
        }

        .instruction-box li {
            margin-bottom: 6px;
        }

        .badge {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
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

            <p>Le informamos que el colaborador <strong>{{ $nombreColaborador }}</strong> ha finalizado y enviado el
                registro de su autoevaluación.</p>

            <div class="instruction-box">
                <strong>📌 Detalles del Proceso:</strong>
                <ul>
                    <li><strong>Colaborador:</strong> {{ $nombreColaborador }}</li>
                    <li><strong>Estado Actual:</strong> <span class="badge">Revisión Final Autoevaluación</span></li>
                </ul>
                <ol>
                    <li>Ingrese a la plataforma corporativa con sus credenciales.</li>
                    <li>Diríjase a la sección de evaluaciones asignadas.</li>
                    <li>Revise las respuestas y proceda a realizar la calificación correspondiente.</li>
                </ol>
            </div>

            <div class="btn-container">
                <a href="{{ env('FRONTEND_URL', 'http://localhost:5173') }}" class="btn" target="_blank">
                    Ingresar a la Plataforma
                </a>
            </div>

            <p style="font-size: 13px; color: #475569;">
                <em><strong>Nota:</strong> Por favor complete la revisión de esta autoevaluación a la brevedad para dar
                    continuidad al proceso.</em>
            </p>
        </div>
        <div class="footer">
            Este es un correo automático generado por OBGROUP - Sistema de Evaluaciones de Desempeño. Por favor no
            responda a este mensaje.
        </div>
    </div>
</body>

</html>
