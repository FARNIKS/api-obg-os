<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EvaluacionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->ID,

            // AUTOR
            'idAutor' => $this->ID_AUTOR,
            'autor'   => new UsuarioResource($this->whenLoaded('autor')),
            'nombreAutor' => $this->relationLoaded('autor') && $this->autor
                ? trim("{$this->autor->NOMBRE} {$this->autor->APELLIDO1} {$this->autor->APELLIDO2}")
                : 'N/A',

            // USUARIO / EVALUADO
            'idUsuario' => $this->ID_USUARIO,
            'usuario'   => new UsuarioResource($this->whenLoaded('usuario')),
            'nombreUsuario' => $this->relationLoaded('usuario') && $this->usuario
                ? trim("{$this->usuario->NOMBRE} {$this->usuario->APELLIDO1} {$this->usuario->APELLIDO2}")
                : 'N/A',

            // LÍDER
            'idLider' => $this->ID_LIDER,
            'lider'   => new UsuarioResource($this->whenLoaded('lider')),
            'nombreLider' => $this->relationLoaded('lider') && $this->lider
                ? trim("{$this->lider->NOMBRE} {$this->lider->APELLIDO1} {$this->lider->APELLIDO2}")
                : 'N/A',

            // FECHAS (Soportando Strings/Carbon)
            'fInicio'       => optional($this->FINICIO)?->format('Y-m-d'),
            'fFin'          => optional($this->FFIN)?->format('Y-m-d'),
            'fCreacion'     => optional($this->FCREACION)?->format('Y-m-d'),
            'fModificacion' => optional($this->FMODIFICACION)?->format('Y-m-d'),

            // ESTADO
            'estado' => [
                'id'    => $this->ESTADO,
                'texto' => $this->whenLoaded('estadoModel', fn() => $this->estadoModel->NOMBRE ?? 'Sin Estado', 'Sin Estado'),
            ],

            // RELACIONES HIJAS
            'objetivos' => ObjetivoResource::collection($this->whenLoaded('objetivos')),
            'demq'      => DemqResource::collection($this->whenLoaded('demq')),
            'mejen'     => MejenResource::collection($this->whenLoaded('mejen')),
            'valores'   => $this->whenLoaded('valores'),
        ];
    }
}
