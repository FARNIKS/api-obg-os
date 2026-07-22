<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ClienteResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->ID,
            'nombre'      => $this->NOMBRE,
            'idPais'      => $this->ID_PAIS,
            'contacto'    => $this->CONTACTO,
            'puesto'      => $this->PUESTO,
            'celular'     => $this->CELULAR,
            'telOficina'  => $this->TELOFICINA,
            'correo'      => $this->CORREO,
            'idSup'       => $this->ID_SUP,
            'observacion' => $this->OBSERVACION,
            'estado'      => $this->ESTADO,

            // Relaciones
            'pais'       => new PaisResource($this->whenLoaded('pais')),
            'supervisor' => new UsuarioResource($this->whenLoaded('supervisor')),
        ];
    }
}
