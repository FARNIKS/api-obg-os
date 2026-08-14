<?php

namespace App\Services;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Evaluacion;

class EvaluacionPdfService
{
    /**
     * Prepara los datos estructurados y compila la vista PDF.
     *
     * @param Evaluacion $evaluacion
     * @return \Barryvdh\DomPDF\PDF
     */
    public function generar(Evaluacion $evaluacion)
    {
        $usuario = $evaluacion->usuario;
        $lider   = $evaluacion->lider;
        $retro   = $evaluacion->retroalimentacionLider;
        $auto    = $evaluacion->autoevaluacion;

        $nombreUsuario = $usuario
            ? trim("{$usuario->NOMBRE} " . ($usuario->APELLIDO1 ?? '') . " " . ($usuario->APELLIDO2 ?? ''))
            : ($evaluacion->nombreUsuario ?? 'Colaborador');

        $nombreLider = $lider
            ? trim("{$lider->NOMBRE} " . ($lider->APELLIDO1 ?? '') . " " . ($lider->APELLIDO2 ?? ''))
            : ($evaluacion->nombreLider ?? 'Líder Asignado');

        $data = [
            'nombreUsuario'           => $nombreUsuario,
            'cargoUsuario'            => $usuario?->puesto?->NOMBRE ?? $usuario?->puesto?->nombre ?? 'Sin Cargo',
            'paisUsuario'             => $usuario?->pais?->NOMBRE ?? $usuario?->pais?->nombre ?? 'N/A',
            'cedulaUsuario'           => $usuario?->CEDULA ?? $usuario?->cedula ?? $usuario?->ID ?? 'N/A',
            'nombreLider'             => $nombreLider,
            'cargoLider'              => $lider?->puesto?->NOMBRE ?? $lider?->puesto?->nombre ?? 'Sin Cargo',
            'cedulaLider'             => $lider?->CEDULA ?? $lider?->cedula ?? $lider?->ID ?? 'N/A',
            'anio'                    => date('Y'),
            'objetivos'               => $evaluacion->objetivos ?? [],
            'resumenDesempenoUsuario' => $auto?->resumenDesempeno ?? $auto?->resumen_desempeno ?? '',
            'resumenDesempenoLider'   => $retro?->resumenDesempenoLider ?? $retro?->resumen_desempeno_lider ?? '',
            'resumenValoresLider'     => $retro?->resumenValoresLider ?? $retro?->resumen_valores_lider ?? '',
            'demostrado'              => $evaluacion->demq ?? [],
            'mejorar'                 => $evaluacion->mejen ?? [],
            'calificacion'            => $retro?->calificacionLider ?? $retro?->calificacion ?? 3,
            'movilidad'               => $auto?->movilidad ?? '4',
        ];

        return Pdf::loadView('pdf.evaluacion_final', $data);
    }
}
