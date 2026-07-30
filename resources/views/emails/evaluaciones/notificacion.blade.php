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

        .attachment-box {
            background-color: #f0fdf4;
            border: 1px solid #bbf7d0;
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .instruction-box {
            background-color: #f1f5f9;
            border-left: 4px solid #2563eb;
            padding: 15px 20px;
            margin: 20px 0;
            border-radius: 0 6px 6px 0;
        }

        .instruction-box ol {
            margin: 10px 0 0 0;
            padding-left: 20px;
        }

        .instruction-box li {
            margin-bottom: 8px;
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
            <p>Estimado/a
                <strong>{{ $evaluacion->usuario?->NOMBRES ?? ($evaluacion->usuario?->NOMBRE ?? 'Colaborador') }}</strong>,
            </p>

            <p>Tu líder
                <strong>{{ $evaluacion->lider?->NOMBRES ?? ($evaluacion->lider?->NOMBRE ?? 'Asignado') }}</strong>
                ha registrado/actualizado la propuesta de objetivos para tu evaluación de desempeño del período
                <strong>{{ $evaluacion->PERIODO ?? date('Y') }}</strong>.
            </p>

            <div class="instruction-box">
                <strong>📌 Instrucciones para completar la revisión:</strong>
                <ol>
                    <li>Ingrese a la plataforma corporativa con sus credenciales.</li>
                    <li>Diríjase a la sección <strong>Mis Evaluaciones</strong>.</li>
                    <li>Seleccione la evaluación correspondiente al período actual y haga clic en <strong>Ver / Revisar
                            Objetivos</strong>.</li>
                    <li>Verifique la lista de objetivos trazados.</li>
                    <li>Al final del formulario encontrará dos opciones:
                        <ul>
                            <li><strong>[ Aceptar Objetivos ]:</strong> Si está de acuerdo con las metas y estrategias
                                planteadas.</li>
                            <li><strong>[ Rechazar Objetivos ]:</strong> Si requiere algún ajuste, indicando el motivo
                                para que su líder realice las correcciones necesarias.</li>
                        </ul>
                    </li>
                </ol>
            </div>

            <div class="btn-container">
                <a href="{{ env('FRONTEND_URL', 'http://localhost:5173') }}" class="btn" target="_blank">
                    Ingresar a la Plataforma
                </a>
            </div>

            <p style="font-size: 13px; color: #475569;">
                <em><strong>Nota:</strong> Por favor complete este procedimiento a la brevedad para dar inicio formal al
                    seguimiento de su desempeño.</em>
            </p>
        </div>
        <div class="footer">
            Este es un correo automático puramente informativo. Por favor no responda a este mensaje.
        </div>
    </div>
</body>

</html>
