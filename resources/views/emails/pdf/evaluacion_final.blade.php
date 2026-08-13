<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Evaluación Final - {{ $nombreUsuario }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #333;
            line-height: 1.4;
        }

        .header-table,
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        .data-table th,
        .data-table td {
            border: 1px solid #ccc;
            padding: 6px;
            text-align: left;
        }

        .data-table th {
            background-color: #f2f2f2;
            font-weight: bold;
        }

        .section-title {
            background-color: #003366;
            color: white;
            padding: 6px;
            font-weight: bold;
            font-size: 12px;
            margin-top: 15px;
            margin-bottom: 5px;
        }

        .box {
            border: 1px solid #ccc;
            padding: 8px;
            min-height: 40px;
            background-color: #fafafa;
            margin-bottom: 10px;
        }

        .check-mark {
            font-weight: bold;
            color: #003366;
        }
    </style>
</head>

<body>

    <h2 style="text-align: center; color: #003366;">EVALUACIÓN DE DESEMPEÑO Y OBJETIVOS</h2>

    <div class="section-title">INFORMACIÓN DEL COLABORADOR</div>
    <table class="header-table">
        <tr>
            <td><strong>Nombre:</strong> {{ $nombreUsuario }}</td>
            <td><strong>Cargo:</strong> {{ $cargoUsuario }}</td>
        </tr>
        <tr>
            <td><strong>País:</strong> {{ $paisUsuario }}</td>
            <td><strong>Código / Cédula:</strong> {{ $cedulaUsuario }}</td>
        </tr>
    </table>

    <div class="section-title">INFORMACIÓN DEL GERENTE / LÍDER</div>
    <table class="header-table">
        <tr>
            <td><strong>Nombre Líder:</strong> {{ $nombreLider }}</td>
            <td><strong>Cargo Líder:</strong> {{ $cargoLider }}</td>
        </tr>
        <tr>
            <td colspan="2"><strong>Código / Cédula:</strong> {{ $cedulaLider }}</td>
        </tr>
    </table>

    <div class="section-title">OBJETIVOS EVALUADOS ({{ $anio }})</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 5%;">#</th>
                <th style="width: 50%;">Objetivo</th>
                <th style="width: 15%;">Estado / Cumplimiento</th>
                <th style="width: 30%;">Comentarios</th>
            </tr>
        </thead>
        <tbody>
            @forelse($objetivos as $index => $obj)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $obj->DESCRIPCION ?? ($obj['descripcion'] ?? 'N/A') }}</td>
                    <td>{{ $obj->STATUS_FINAL ?? ($obj['statusFinal'] ?? 'Pendiente') }}</td>
                    <td>{{ $obj->COMENTARIO ?? ($obj['comentario'] ?? '') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align: center;">No hay objetivos registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="section-title">RESUMEN DE DESEMPEÑO VS OBJETIVOS (COLABORADOR)</div>
    <div class="box">{{ $resumenDesempenoUsuario ?: 'Sin respuesta registrada.' }}</div>

    <div class="section-title">RESUMEN DEL GERENTE / LÍDER SOBRE EL DESEMPEÑO</div>
    <div class="box">{{ $resumenDesempenoLider ?: 'Sin respuesta registrada.' }}</div>

    <div class="section-title">VIVIENDO NUESTROS VALORES</div>
    <p><strong>Este año he demostrado que:</strong></p>
    <ul>
        @forelse($demostrado as $dem)
            <li>{{ $dem->DEMQ ?? ($dem['texto'] ?? '') }}</li>
        @empty
            <li>No se registraron demostraciones.</li>
        @endforelse
    </ul>

    <p><strong>Me gustaría mejorar en:</strong></p>
    <ul>
        @forelse($mejorar as $mej)
            <li>{{ $mej->MEJEN ?? ($mej['texto'] ?? '') }}</li>
        @empty
            <li>No se registraron áreas de mejora.</li>
        @endforelse
    </ul>

    <div class="section-title">RESUMEN DEL LÍDER SOBRE VALORES Y MEJORAS</div>
    <div class="box">{{ $resumenValoresLider ?: 'Sin respuesta registrada.' }}</div>

    <div class="section-title">RESULTADO DE LA EVALUACIÓN DE DESEMPEÑO</div>
    <table class="data-table">
        <tr>
            <td style="width: 10%; text-align: center;">[{!! $calificacion == 1 ? '<span class="check-mark"> X </span>' : '&nbsp;' !!}]</td>
            <td><strong>1 - Sobresaliente:</strong> Excede consistentemente en cumplimiento y valores.</td>
        </tr>
        <tr>
            <td style="text-align: center;">[{!! $calificacion == 2 ? '<span class="check-mark"> X </span>' : '&nbsp;' !!}]</td>
            <td><strong>2 - Excede las Expectativas:</strong> Superó expectativas con orientación mínima.</td>
        </tr>
        <tr>
            <td style="text-align: center;">[{!! $calificacion == 3 ? '<span class="check-mark"> X </span>' : '&nbsp;' !!}]</td>
            <td><strong>3 - Cumple las Expectativas:</strong> Logra las expectativas en el qué y el cómo.</td>
        </tr>
        <tr>
            <td style="text-align: center;">[{!! $calificacion == 4 ? '<span class="check-mark"> X </span>' : '&nbsp;' !!}]</td>
            <td><strong>4 - Parcialmente cumple:</strong> Cumplió con dificultades o inconsistencias.</td>
        </tr>
        <tr>
            <td style="text-align: center;">[{!! $calificacion == 5 ? '<span class="check-mark"> X </span>' : '&nbsp;' !!}]</td>
            <td><strong>5 - Por debajo de las Expectativas:</strong> No cumplió con lo acordado.</td>
        </tr>
    </table>

    <div class="section-title">MOVILIDAD (PRÓXIMOS 3 AÑOS)</div>
    <p>
        [ {!! $movilidad == '1' ? '<b>X</b>' : '&nbsp;' !!} ] 1 - Movilidad Internacional<br>
        [ {!! $movilidad == '2' ? '<b>X</b>' : '&nbsp;' !!} ] 2 - Movilidad Doméstica<br>
        [ {!! $movilidad == '3' ? '<b>X</b>' : '&nbsp;' !!} ] 3 - Internacional y Nacional<br>
        [ {!! $movilidad == '4' ? '<b>X</b>' : '&nbsp;' !!} ] 4 - Sin Movilidad
    </p>

</body>

</html>
