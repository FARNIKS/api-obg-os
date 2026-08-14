<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Evaluación Final - {{ $nombreUsuario }}</title>
    <style>
        @page {
            margin: 28px 32px;
        }

        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 11px;
            color: #1f2937;
            line-height: 1.4;
        }

        h2.main-title {
            text-align: center;
            color: #003366;
            margin: 0 0 12px 0;
            font-size: 15px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .notice-banner {
            background-color: #f8fafc;
            border-left: 4px solid #003366;
            padding: 8px 12px;
            font-size: 9.5px;
            color: #475569;
            margin-bottom: 14px;
            border-radius: 0 4px 4px 0;
        }

        .section-header {
            background-color: #003366;
            color: #ffffff;
            padding: 6px 10px;
            font-weight: bold;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-top: 16px;
            margin-bottom: 4px;
            border-radius: 2px;
        }

        .section-subtitle {
            font-size: 9.5px;
            color: #64748b;
            font-style: italic;
            margin-bottom: 8px;
            display: block;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        /* TABLAS INFORMATIVAS */
        .info-table td {
            border: 1px solid #d1d5db;
            padding: 7px 9px;
            background-color: #ffffff;
            font-size: 10.5px;
        }

        .info-table td.label {
            background-color: #f1f5f9;
            font-weight: bold;
            color: #003366;
            width: 28%;
        }

        /* TABLA DE OBJETIVOS (Distribución fija para textos largos) */
        .data-table {
            table-layout: fixed;
            word-wrap: break-word;
        }

        .data-table th {
            background-color: #e2e8f0;
            color: #003366;
            border: 1px solid #cbd5e1;
            padding: 6px 5px;
            font-weight: bold;
            text-align: left;
            font-size: 9.5px;
            text-transform: uppercase;
        }

        .data-table td {
            border: 1px solid #cbd5e1;
            padding: 6px 5px;
            vertical-align: top;
            font-size: 9.5px;
            line-height: 1.35;
        }

        .data-table tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }

        /* CAJAS DE TEXTO / RESUMEN */
        .box-content {
            border: 1px solid #cbd5e1;
            background-color: #fafafa;
            padding: 10px;
            min-height: 40px;
            margin-bottom: 10px;
            font-size: 10.5px;
            line-height: 1.45;
            white-space: pre-line;
            border-radius: 2px;
        }

        /* TABLA CONTENEDORA DE VALORES */
        .values-table {
            margin-top: 6px;
        }

        .values-table>tbody>tr>td {
            width: 50%;
            vertical-align: top;
            padding: 0 5px 0 0;
        }

        .values-table>tbody>tr>td:last-child {
            padding: 0 0 0 5px;
        }

        .list-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }

        .list-table td {
            border: 1px solid #cbd5e1;
            padding: 7px 9px;
            font-size: 10px;
            background-color: #ffffff;
            vertical-align: top;
        }

        /* TABLA DE CALIFICACIÓN */
        .rating-table td {
            border: 1px solid #cbd5e1;
            padding: 7px 9px;
            vertical-align: top;
            font-size: 10px;
        }

        .rating-check {
            width: 6%;
            text-align: center;
            font-weight: bold;
            font-size: 12px;
            color: #003366;
            background-color: #f1f5f9;
        }

        .rating-title {
            width: 24%;
            font-weight: bold;
            color: #003366;
            background-color: #f8fafc;
        }

        .rating-desc {
            width: 70%;
            color: #334155;
            line-height: 1.35;
        }

        /* TABLA DE MOVILIDAD */
        .mobility-table td {
            border: 1px solid #cbd5e1;
            padding: 7px 9px;
            background-color: #ffffff;
            font-size: 10.5px;
        }

        .mobility-check {
            width: 6%;
            text-align: center;
            font-weight: bold;
            font-size: 12px;
            color: #003366;
            background-color: #f1f5f9;
        }
    </style>
</head>

<body>

    <h2 class="main-title">Evaluación de Desempeño y Objetivos</h2>

    <div class="notice-banner">
        Para garantizar que la calificación de desempeño del colaborador sea capturada adecuadamente, este formulario
        debe completarse y enviarse por correo electrónico a <strong>Talentohumano@corporacionob.com</strong>.
    </div>

    <!-- INFORMACIÓN DEL COLABORADOR -->
    <div class="section-header">Información del Colaborador</div>
    <span class="section-subtitle">Espacio para ser completado por el colaborador:</span>
    <table class="info-table">
        <tr>
            <td class="label">Nombre del Colaborador:</td>
            <td>{{ $nombreUsuario }}</td>
            <td class="label">Nombre del Cargo:</td>
            <td>{{ $cargoUsuario }}</td>
        </tr>
        <tr>
            <td class="label">País donde trabaja:</td>
            <td>{{ $paisUsuario }}</td>
            <td class="label">Código / Cédula:</td>
            <td>{{ $cedulaUsuario }}</td>
        </tr>
    </table>

    <!-- INFORMACIÓN DEL GERENTE -->
    <div class="section-header">Información del Gerente</div>
    <span class="section-subtitle">Espacio para ser completado por el Gerente / Líder Responsable:</span>
    <table class="info-table">
        <tr>
            <td class="label">Nombre del Gerente / Líder:</td>
            <td>{{ $nombreLider }}</td>
            <td class="label">Nombre del Cargo:</td>
            <td>{{ $cargoLider }}</td>
        </tr>
        <tr>
            <td class="label">Código del Gerente / Líder:</td>
            <td colspan="3">{{ $cedulaLider }}</td>
        </tr>
    </table>

    <!-- OBJETIVOS A EVALUAR -->
    <div class="section-header">Objetivos a Evaluar</div>
    <span class="section-subtitle">De acuerdo con los objetivos establecidos a inicio de año coloque en el
        recuadro:</span>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 4%; text-align: center;">#</th>
                <th style="width: 16%;">Objetivo</th>
                <th style="width: 28%;">Metas Específicas</th>
                <th style="width: 28%;">Estrategia</th>
                <th style="width: 12%;">Medida</th>
                <th style="width: 12%;">Estatus RMA</th>
            </tr>
        </thead>
        <tbody>
            @forelse($objetivos as $index => $obj)
                <tr>
                    <td style="text-align: center; font-weight: bold; color: #003366;">{{ $index + 1 }}</td>
                    <td style="font-weight: 600;">
                        {{ is_object($obj) ? $obj->DESCRIPCION ?? 'N/A' : $obj['descripcion'] ?? 'N/A' }}</td>
                    <td>{{ is_object($obj) ? $obj->METASESP ?? 'N/A' : $obj['metasEsp'] ?? 'N/A' }}</td>
                    <td>{{ is_object($obj) ? $obj->ESTRATEGIAOBJ ?? 'N/A' : $obj['estrategiaObj'] ?? 'N/A' }}</td>
                    <td>{{ is_object($obj) ? $obj->MEDIDAOBJ ?? 'N/A' : $obj['medidaObj'] ?? 'N/A' }}</td>
                    <td>{{ is_object($obj) ? $obj->STATUSRMA ?? 'N/A' : $obj['statusRma'] ?? 'N/A' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center; color: #64748b; padding: 10px;">No hay objetivos
                        registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- RESUMEN COLABORADOR -->
    <div class="section-header">Resumen sobre el Desempeño vs los Objetivos del {{ $anio }}</div>
    <span class="section-subtitle">Espacio para ser completado por el colaborador:</span>
    <div class="box-content">
        {{ $resumenDesempenoUsuario ?: 'Sin respuesta registrada.' }}
    </div>

    <!-- RESUMEN LÍDER -->
    <div class="section-header">Resumen del Gerente / Líder Responsable sobre el Desempeño del Colaborador vs
        Cumplimiento de Objetivos {{ $anio }}</div>
    <span class="section-subtitle">Espacio para ser completado por el Gerente / Líder Responsable:</span>
    <div class="box-content">
        {{ $resumenDesempenoLider ?: 'Sin respuesta registrada.' }}
    </div>

    <!-- VIVIENDO NUESTROS VALORES -->
    <div class="section-header">Viviendo Nuestros Valores</div>
    <p style="margin: 4px 0 8px 0; font-size: 9.5px; color: #334155; text-align: justify; line-height: 1.35;">
        Cuando se trata de Desempeño, no solo es importante el QUÉ, para nuestra organización el CÓMO logras los
        resultados es igual de importante, por eso le invitamos a que nos cuente cómo viviste los valores de la compañía
        y cómo te ayudaron al cumplimiento de los objetivos. ¿Qué valores has vivido más este año? ¿En qué valor te
        gustaría trabajar más? Elija no más de dos para cada uno y díganos por qué.
    </p>

    <table class="values-table">
        <tbody>
            <tr>
                <td>
                    <strong style="color: #003366; font-size: 10.5px; display: block; margin-bottom: 2px;">
                        Este año he demostrado que...
                    </strong>
                    <table class="list-table">
                        <tbody>
                            @forelse($demostrado as $dem)
                                <tr>
                                    <td>{{ is_object($dem) ? $dem->DEMQ ?? '' : $dem['texto'] ?? '' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td style="text-align: center; color: #64748b;">No se registraron demostraciones.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </td>
                <td>
                    <strong style="color: #003366; font-size: 10.5px; display: block; margin-bottom: 2px;">
                        Me gustaría mejorar en...
                    </strong>
                    <table class="list-table">
                        <tbody>
                            @forelse($mejorar as $mej)
                                <tr>
                                    <td>{{ is_object($mej) ? $mej->MEJEN ?? '' : $mej['texto'] ?? '' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td style="text-align: center; color: #64748b;">No se registraron áreas de mejora.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </td>
            </tr>
        </tbody>
    </table>

    <!-- RESUMEN VALORES LÍDER -->
    <div class="section-header">Resumen del Gerente o Líder Responsable sobre los Valores y Mejoras del Colaborador
    </div>
    <span class="section-subtitle">Espacio para ser completado por el Gerente / Líder Responsable:</span>
    <div class="box-content">
        {{ $resumenValoresLider ?: 'Sin respuesta registrada.' }}
    </div>

    <!-- RESULTADO EVALUACIÓN -->
    <div class="section-header">Resultado de la Evaluación de Desempeño</div>
    <span class="section-subtitle">Espacio para ser completado por el Gerente / Líder. Por favor coloque una X al lado
        de la calificación correspondiente para el Colaborador:</span>
    <table class="rating-table">
        <tr>
            <td class="rating-check">[{!! $calificacion == 1 ? 'X' : '&nbsp;' !!}]</td>
            <td class="rating-title">Sobresaliente</td>
            <td class="rating-desc">Significativamente y consistentemente excede las expectativas tanto en el
                cumplimiento de objetivos (qué) como en los valores y comportamientos sirviendo de modelo para otros
                (cómo). Ejecuta objetivos y responsabilidades con un alto grado de autonomía.</td>
        </tr>
        <tr>
            <td class="rating-check">[{!! $calificacion == 2 ? 'X' : '&nbsp;' !!}]</td>
            <td class="rating-title">Excede las Expectativas</td>
            <td class="rating-desc">Constantemente superó las expectativas tanto en el cumplimiento de objetivos (qué)
                como en los valores y comportamientos (cómo). Ejecuta objetivos y responsabilidades con una orientación
                mínima.</td>
        </tr>
        <tr>
            <td class="rating-check">[{!! $calificacion == 3 ? 'X' : '&nbsp;' !!}]</td>
            <td class="rating-title">Cumple con las Expectativas</td>
            <td class="rating-desc">Logra y/u ocasionalmente excede las expectativas en el cumplimiento de objetivos
                (qué) junto con la demostración de valores y comportamientos (cómo). Ejecuta objetivos y
                responsabilidades con el nivel esperado de orientación.</td>
        </tr>
        <tr>
            <td class="rating-check">[{!! $calificacion == 4 ? 'X' : '&nbsp;' !!}]</td>
            <td class="rating-title">Parcialmente cumple las Expectativas</td>
            <td class="rating-desc">Cumplió con dificultades, pero no con todas las expectativas de desempeño. Puede no
                equilibrar consistentemente el "qué" y el "cómo". La demostración de capacidades, valores y/o
                comportamientos necesarios es inconsistente. Requiere guía y supervisión más allá de lo que se espera
                que ejecute las responsabilidades.</td>
        </tr>
        <tr>
            <td class="rating-check">[{!! $calificacion == 5 ? 'X' : '&nbsp;' !!}]</td>
            <td class="rating-title">Por debajo de las Expectativas</td>
            <td class="rating-desc">No cumplió con las expectativas acordadas en cuanto al cumplimiento de objetivos
                (qué) y/o demostración de valores y comportamientos (cómo). Requiere una guía y supervisión excesiva.
            </td>
        </tr>
    </table>

    <!-- MOVILIDAD -->
    <div class="section-header">Movilidad</div>
    <span class="section-subtitle">Espacio para ser completado por el colaborador, coloque una X en la movilidad que
        tiene para laborar en los próximos 3 años:</span>
    <table class="mobility-table">
        <tr>
            <td class="mobility-check">[{!! $movilidad == '1' ? 'X' : '&nbsp;' !!}]</td>
            <td><strong>1 - Movilidad Internacional</strong></td>
        </tr>
        <tr>
            <td class="mobility-check">[{!! $movilidad == '2' ? 'X' : '&nbsp;' !!}]</td>
            <td><strong>2 - Movilidad Doméstica (dentro del mismo país)</strong></td>
        </tr>
        <tr>
            <td class="mobility-check">[{!! $movilidad == '3' ? 'X' : '&nbsp;' !!}]</td>
            <td><strong>3 - Internacional y Nacional</strong></td>
        </tr>
        <tr>
            <td class="mobility-check">[{!! $movilidad == '4' ? 'X' : '&nbsp;' !!}]</td>
            <td><strong>4 - Sin movilidad</strong></td>
        </tr>
    </table>

    <!-- RECONOCIMIENTO / APROBACIÓN -->
    <div class="section-header">Reconocimiento / Aprobación</div>
    <span class="section-subtitle">Espacio para ser completado por el colaborador y el Gerente / Líder
        responsable:</span>
    <table class="info-table">
        <tr>
            <td class="label">Nombre del Colaborador:</td>
            <td>{{ $nombreUsuario }}</td>
            <td class="label">Fecha de Aprobación:</td>
            <td>{{ $fechaAutoevaluacion ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td class="label">Nombre del Gerente / Líder Directo:</td>
            <td>{{ $nombreLider }}</td>
            <td class="label">Fecha de Aprobación:</td>
            <td>{{ $fechaAprobacionLider ?? 'N/A' }}</td>
        </tr>
    </table>

</body>

</html>
