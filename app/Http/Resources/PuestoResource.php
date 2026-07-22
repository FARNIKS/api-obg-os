<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PuestoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'       => $this->ID,
            'nombre'   => $this->NOMBRE,
            'estado'   => $this->ESTADO,
            'idax'     => $this->IDAX,
            'usuarios' => UsuarioResource::collection($this->whenLoaded('usuarios')),
        ];
    }
}
