<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #333;
            line-height: 1.6;
        }

        .container {
            max-width: 650px;
            margin: 0 auto;
            border: 1px solid #e0e0e0;
            padding: 25px;
            border-top: 5px solid #0056b3;
        }

        .header {
            font-size: 18px;
            font-weight: bold;
            color: #0056b3;
            margin-bottom: 15px;
        }

        .info-box {
            background: #f4f6f9;
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 20px;
        }

        .footer {
            font-size: 11px;
            color: #777;
            margin-top: 25px;
            text-align: center;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">Cierre de Evaluación de Desempeño</div>
        <p>Se adjunta el reporte oficial consolidado del proceso de evaluación correspondiente a:</p>

        <div class="info-box">
            <strong>Colaborador:</strong> {{ $evaluacion->usuario->nombreCompleto ?? 'N/A' }}<br>
            <strong>Líder Evaluador:</strong> {{ $evaluacion->lider->nombreCompleto ?? 'N/A' }}<br>
            <strong>Periodo:</strong> {{ \Carbon\Carbon::parse($evaluacion->FINICIO)->format('d/m/Y') }} -
            {{ \Carbon\Carbon::parse($evaluacion->FFIN)->format('d/m/Y') }}
        </div>

        <p>En el archivo adjunto encontrará el desglose de objetivos cumplidos, oportunidades de mejora (MEJEN),
            fortalezas (DEMQ) y la calificación final otorgada.</p>

        <div class="footer">
            Mensaje generado automáticamente por OBGROUP.
        </div>
    </div>
</body>

</html>
