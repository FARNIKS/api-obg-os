<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaisResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'       => $this->ID,
            'nombre'   => $this->NOMBRE,
            'estado'   => $this->ESTADO,
            'usuarios' => UsuarioResource::collection($this->whenLoaded('usuarios')),
            'clientes' => $this->whenLoaded('clientes'),
        ];
    }
}
