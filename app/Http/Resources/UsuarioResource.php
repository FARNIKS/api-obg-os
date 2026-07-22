<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UsuarioResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->ID,
            'nombre'        => $this->NOMBRE,
            'apellido1'     => $this->APELLIDO1,
            'apellido2'     => $this->APELLIDO2,
            'nombreCompleto' => trim("{$this->NOMBRE} {$this->APELLIDO1} {$this->APELLIDO2}"),
            'correo'        => $this->CORREO,
            'cedula'        => $this->CEDULA,
            'idPuesto'      => $this->ID_PUESTO,
            'idPais'        => $this->ID_PAIS,
            'idLider'       => $this->ID_LIDER,
            'estado'        => $this->ESTADO,
            'alias'         => $this->ALIAS,
            'tAcceso'       => $this->TACCESO,
            'idCliente'     => $this->ID_CLIENTE,
            'correoPer'     => $this->CORREOPER,
            'sexo'          => $this->SEXO,
            'estatus'       => $this->ESTATUS,
            'idGrupo'       => $this->ID_GRUPO,
            'celular'       => $this->CELULAR,
            'telOficina'    => $this->TELOFICINA,
            'horario'       => $this->HORARIO,
            'dirOficina'    => $this->DIROFICINA,
            'fIngreso'      => $this->FINGRESO,
            'fNacimiento'   => $this->FNACIMIENTO,

            // Carga condicional de relaciones si vienen incluyentes en la consulta
            'puesto'  => $this->whenLoaded('puesto'),
            'pais'    => $this->whenLoaded('pais'),
            'grupo'   => $this->whenLoaded('grupo'),
            'cliente' => $this->whenLoaded('cliente'),
            'lider'   => $this->whenLoaded('lider'),
        ];
    }
}
