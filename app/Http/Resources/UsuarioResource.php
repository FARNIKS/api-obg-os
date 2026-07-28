<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UsuarioResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->ID,
            'nombre'         => $this->NOMBRE,
            'apellido1'      => $this->APELLIDO1,
            'apellido2'      => $this->APELLIDO2,
            'nombreCompleto' => trim("{$this->NOMBRE} {$this->APELLIDO1} {$this->APELLIDO2}"),
            'correo'         => $this->CORREO,
            'cedula'         => $this->CEDULA,

            // Relaciones: devolvemos la propiedad/nombre real en lugar de solo el ID
            'puesto'  => $this->puesto?->NOMBRE ?? $this->ID_PUESTO,
            'pais'    => $this->pais?->NOMBRE ?? $this->ID_PAIS,
            'cliente' => $this->cliente?->NOMBRE_COMERCIAL ?? $this->ID_CLIENTE,
            'grupo'   => $this->grupo?->NOMBRE ?? $this->ID_GRUPO,
            'lider'   => $this->lider ? trim("{$this->lider->NOMBRE} {$this->lider->APELLIDO1}") : null,

            // Traducción de códigos/estatus a texto legible
            'sexo'    => match ($this->SEXO) {
                'M' => 'Masculino',
                'F' => 'Femenino',
                default => 'No especificado'
            },
            'estado'  => $this->ESTADO == 1 ? 'Activo' : 'Inactivo',
            'estatus' => $this->ESTATUS, // O usa match() si maneja códigos numéricos

            // Datos de contacto y adicionales
            'alias'       => $this->ALIAS,
            'tAcceso'     => $this->TACCESO,
            'correoPer'   => $this->CORREOPER,
            'celular'     => $this->CELULAR,
            'telOficina'  => $this->TELOFICINA,
            'horario'     => $this->HORARIO,
            'dirOficina'  => $this->DIROFICINA,
            'fIngreso'    => $this->FINGRESO,
            'fNacimiento' => $this->FNACIMIENTO,
        ];
    }
}
