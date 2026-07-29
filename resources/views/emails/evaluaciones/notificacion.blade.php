<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notificación de Evaluación</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            color: #333333;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 600px;
            background-color: #ffffff;
            margin: 0 auto;
            padding: 30px;
            border-radius: 8px;
            border-top: 4px solid #0056b3;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        h2 {
            color: #0056b3;
            margin-top: 0;
        }

        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #eeeeee;
            font-size: 12px;
            color: #777777;
            text-align: center;
        }

        .alert {
            background-color: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 4px;
            margin: 15px 0;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Notificación de Evaluación de Desempeño</h2>

        <p>Estimado(a)
            <strong>{{ $evaluacion->usuario->nombreCompleto ?? ($evaluacion->usuario->nombre ?? 'Colaborador') }}</strong>
            / <strong>{{ $evaluacion->lider->nombreCompleto ?? ($evaluacion->lider->nombre ?? 'Líder') }}</strong>,
        </p>

        <p>Se ha registrado un evento relevante en la evaluación con rango de fechas
            <strong>{{ \Carbon\Carbon::parse($evaluacion->FINICIO)->format('d/m/Y') }}</strong> a
            <strong>{{ \Carbon\Carbon::parse($evaluacion->FFIN)->format('d/m/Y') }}</strong>.
        </p>

        <p><strong>Evento registrado:</strong> {{ str_replace('_', ' ', strtoupper($tipoEvento)) }}</p>

        @if ($evaluacion->relationLoaded('objetivos') && $evaluacion->objetivos->count() > 0)
            <div style="margin-top: 20px;">
                <h3 style="color: #0056b3; font-size: 14px; border-bottom: 1px solid #eee; padding-bottom: 5px;">
                    Objetivos Asociados:</h3>
                <ul style="padding-left: 15px; font-size: 13px;">
                    @foreach ($evaluacion->objetivos as $obj)
                        <li style="margin-bottom: 8px;">
                            <strong>{{ $obj->DESCRIPCION }}</strong>
                            @if ($obj->METASESP)
                                <br><span style="color: #555;">Meta: {{ $obj->METASESP }}</span>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        <p>Por favor, ingrese al sistema para revisar los detalles correspondientes.</p>

        <div class="footer">
            <p>Este es un mensaje automático generado por la plataforma de Evaluaciones de OBGROUP. Por favor no
                responda a este correo.</p>
        </div>
    </div>
</body>

</html>
