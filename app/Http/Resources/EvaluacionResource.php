<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EvaluacionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        // Resguardo para formatear fechas de tipo String o Carbon
        $formatDate = function ($date) {
            if (!$date) return null;
            return $date instanceof \Carbon\Carbon
                ? $date->format('Y-m-d')
                : date('Y-m-d', strtotime($date));
        };

        return [
            'id' => $this->ID ?? $this->id,

            // AUTOR
            'idAutor'     => $this->ID_AUTOR,
            'autor'       => new UsuarioResource($this->whenLoaded('autor')),
            'nombreAutor' => $this->relationLoaded('autor') && $this->autor
                ? trim("{$this->autor->NOMBRE} {$this->autor->APELLIDO1} {$this->autor->APELLIDO2}")
                : 'N/A',

            // USUARIO / EVALUADO
            'idUsuario'     => $this->ID_USUARIO,
            'usuario'       => new UsuarioResource($this->whenLoaded('usuario')),
            'nombreUsuario' => $this->relationLoaded('usuario') && $this->usuario
                ? trim("{$this->usuario->NOMBRE} {$this->usuario->APELLIDO1} {$this->usuario->APELLIDO2}")
                : 'N/A',

            // LÍDER
            'idLider'     => $this->ID_LIDER,
            'lider'       => new UsuarioResource($this->whenLoaded('lider')),
            'nombreLider' => $this->relationLoaded('lider') && $this->lider
                ? trim("{$this->lider->NOMBRE} {$this->lider->APELLIDO1} {$this->lider->APELLIDO2}")
                : 'N/A',

            // FECHAS
            'fInicio'       => $formatDate($this->FINICIO),
            'fFin'          => $formatDate($this->FFIN),
            'fCreacion'     => $formatDate($this->FCREACION),
            'fModificacion' => $formatDate($this->FMODIFICACION),

            // ESTADO (Alias dual para soportar frontend en formato objeto o modelo)
            'estado' => [
                'id'    => $this->ESTADO,
                'texto' => $this->relationLoaded('estadoModel') && $this->estadoModel ? $this->estadoModel->NOMBRE : 'Sin Estado',
            ],
            'estado_model' => $this->whenLoaded('estadoModel'),

            // RELACIONES HIJAS
            'objetivos' => ObjetivoResource::collection($this->whenLoaded('objetivos')),
            'demq'      => DemqResource::collection($this->whenLoaded('demq')),
            'mejen'     => MejenResource::collection($this->whenLoaded('mejen')),
            'valores'   => $this->whenLoaded('valores'),
        ];
    }
}
