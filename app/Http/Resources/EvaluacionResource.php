<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EvaluacionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->ID,
            'idUsuario'    => $this->ID_USUARIO,
            'idLider'      => $this->ID_LIDER,
            'idAutor'      => $this->ID_AUTOR,
            'fInicio'      => $this->FINICIO,
            'fFin'         => $this->FFIN,
            'fCreacion'    => $this->FCREACION,
            'fModificacion' => $this->FMODIFICACION,
            'estado'       => $this->ESTADO,

            // Relaciones usando los Resources correspondientes si están cargados
            'usuario'   => new UsuarioResource($this->whenLoaded('usuario')),
            'lider'     => new UsuarioResource($this->whenLoaded('lider')),
            'autor'     => new UsuarioResource($this->whenLoaded('autor')),
            'objetivos' => ObjetivoResource::collection($this->whenLoaded('objetivos')),
            'demq'      => DemqResource::collection($this->whenLoaded('demq')),
            'mejen'     => MejenResource::collection($this->whenLoaded('mejen')),
            'valores'   => $this->whenLoaded('valores'),
        ];
    }
}
