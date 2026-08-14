<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EvaluacionDetalleResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        // Mapeo apuntando a la relación $this->valores
        $valores = $this->valores ? $this->valores->pluck('VALOR', 'ID_VAL_EVA') : collect();

        return [
            'id'             => $this->ID,
            'estado'         => $this->ESTADO,
            'fcreacion'      => $this->FCREACION,
            'fmodificacion'  => $this->FMODIFICACION,
            'finicio'        => $this->FINICIO,
            'ffin'           => $this->FFIN,
            'usuario' => [
                'id'             => $this->usuario?->ID,
                'nombreCompleto' => trim("{$this->usuario?->NOMBRE} {$this->usuario?->APELLIDO1} {$this->usuario?->APELLIDO2}"),
                'cedula'         => $this->usuario?->CEDULA,
                'correo'         => $this->usuario?->CORREO,
                'cargo'          => $this->usuario?->puesto?->NOMBRE,
                'pais'           => $this->usuario?->pais?->NOMBRE,
            ],
            'lider' => [
                'id'             => $this->lider?->ID,
                'nombreCompleto' => trim("{$this->lider?->NOMBRE} {$this->lider?->APELLIDO1} {$this->lider?->APELLIDO2}"),
                'cedula'         => $this->lider?->CEDULA,
                'correo'         => $this->lider?->CORREO,
                'cargo'          => $this->lider?->puesto?->NOMBRE,
            ],
            'autoevaluacion' => [
                'resumenDesempeno' => $valores->get(1) ?? '',
                'movilidad'        => $valores->get(2) ?? '',
                'fechaAprobacion'  => $valores->get(3) ?? null,
            ],
            'retroalimentacionLider' => [
                'resumenDesempenoLider' => $valores->get(4) ?? '',
                'resumenValoresLider'   => $valores->get(5) ?? '',
                'calificacionLider'     => $valores->get(6) ?? '3',
                'fechaAprobacionLider'  => $valores->get(7) ?? null,
            ],
            'objetivos' => $this->whenLoaded('objetivos'),
            'demq'      => $this->whenLoaded('demq'),
            'mejen'     => $this->whenLoaded('mejen'),
        ];
    }
}
