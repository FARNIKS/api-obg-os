<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EvaluacionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->ID,

            // 1. El ID puro por si lo necesitas
            'idAutor'       => $this->ID_AUTOR,

            // 2. El objeto completo con todos sus campos (gracias a tu UsuarioResource intacto)
            'autor'         => new UsuarioResource($this->whenLoaded('autor')),

            // 3. ¡SOLUCIÓN DIRECTA! El nombre completo plano para que lo leas al instante sin enredos
            'nombreAutor'   => $this->autor ? trim("{$this->autor->NOMBRE} {$this->autor->APELLIDO1} {$this->autor->APELLIDO2}") : 'N/A',

            // Lo mismo para usuario y líder si lo requieres:
            'idUsuario'     => $this->ID_USUARIO,
            'usuario'       => new UsuarioResource($this->whenLoaded('usuario')),
            'nombreUsuario' => $this->usuario ? trim("{$this->usuario->NOMBRE} {$this->usuario->APELLIDO1} {$this->usuario->APELLIDO2}") : 'N/A',

            'idLider'       => $this->ID_LIDER,
            'lider'         => new UsuarioResource($this->whenLoaded('lider')),
            'nombreLider'   => $this->lider ? trim("{$this->lider->NOMBRE} {$this->lider->APELLIDO1} {$this->lider->APELLIDO2}") : 'N/A',

            // Fechas formateadas
            'fInicio'       => optional($this->FINICIO)?->format('Y-m-d'),
            'fFin'          => optional($this->FFIN)?->format('Y-m-d'),
            'fCreacion'     => optional($this->FCREACION)?->format('Y-m-d'),
            'fModificacion' => optional($this->FMODIFICACION)?->format('Y-m-d'),

            // Estado
            'estado'        => [
                'id'     => $this->ESTADO,
                'texto'  => $this->estadoModel->NOMBRE ?? 'Sin Estado',
            ],

            // Relaciones
            'objetivos'     => ObjetivoResource::collection($this->whenLoaded('objetivos')),
            'demq'          => DemqResource::collection($this->whenLoaded('demq')),
            'mejen'         => MejenResource::collection($this->whenLoaded('mejen')),
            'valores'       => $this->whenLoaded('valores'),
        ];
    }
}
