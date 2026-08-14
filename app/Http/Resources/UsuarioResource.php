<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UsuarioResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $nombreCompleto = trim(preg_replace('/\s+/', ' ', str_replace('N/A', '', "{$this->NOMBRE} {$this->APELLIDO1} {$this->APELLIDO2}")));

        $nombreLider = $this->lider
            ? trim(preg_replace('/\s+/', ' ', str_replace('N/A', '', "{$this->lider?->NOMBRE} {$this->lider?->APELLIDO1} {$this->lider?->APELLIDO2}")))
            : 'N/A';

        return [
            'id'             => $this->ID ?? $this->id,
            'nombre'         => $this->NOMBRE ?? '',
            'apellido1'      => $this->APELLIDO1 ?? '',
            'apellido2'      => $this->APELLIDO2 ?? '',
            'nombreCompleto' => $nombreCompleto ?: 'N/A',
            'correo'         => $this->CORREO ?? 'N/A',
            'cedula'         => $this->CEDULA ?? 'N/A',
            'alias'          => $this->ALIAS ?? 'N/A',
            'rol'       => $this->ROL ?? 'colaborador',
            'codRol'    => $this->ROL ?? 'colaborador',

            'puesto'         => $this->puesto?->NOMBRE ?? 'N/A',
            'pais'           => $this->pais?->NOMBRE ?? 'N/A',
            'cliente'        => $this->cliente?->NOMBRE ?? $this->cliente?->NOMBRE_COMERCIAL ?? 'N/A',
            'grupo'          => $this->grupo?->NOMBRE ?? 'N/A',
            'lider'          => $nombreLider ?: 'N/A',

            'sexo'           => match ($this->SEXO) {
                'M'     => 'Masculino',
                'F'     => 'Femenino',
                default => 'N/A'
            },
            'tAcceso'        => match ((int) $this->TACCESO) {
                1       => 'Interno',
                2       => 'Externo',
                default => 'N/A'
            },
            'estado'         => (bool) $this->ESTADO ? 'Activo' : 'Inactivo',
            'estatus'        => $this->ESTATUS ?? 'N/A',

            'idPuesto'       => $this->ID_PUESTO ?? null,
            'idPais'         => $this->ID_PAIS ?? null,
            'idCliente'      => $this->ID_CLIENTE ?? null,
            'idGrupo'        => $this->ID_GRUPO ?? null,
            'idLider'        => $this->ID_LIDER ?? null,
            'codSexo'        => $this->SEXO ?? null,
            'codTAcce'       => $this->TACCESO ?? null,
            'codEstado'      => (bool) ($this->ESTADO ?? 0),

            'correoPer'      => $this->CORREOPER ?? 'N/A',
            'celular'        => $this->CELULAR ?? 'N/A',
            'telOficina'     => $this->TELOFICINA ?? 'N/A',
            'telCasa'        => $this->TELCASA ?? 'N/A',
            'telEmerg'       => $this->TELEMERG ?? 'N/A',
            'horario'        => $this->HORARIO ?? 'N/A',
            'dirOficina'     => $this->DIROFICINA ?? 'N/A',
            'dirCasa'        => $this->DIRCASA ?? 'N/A',
            'padres'         => $this->PADRES ?? 'N/A',
            'perVisita'      => $this->PERVISITA ?? 'N/A',
            'usrSdk'         => $this->USRSDK ?? 'N/A',
            'personLidHp'    => $this->PERSONLIDHP ?? 'N/A',
            'personEmailHp'  => $this->PERSONEMAILHP ?? 'N/A',
            'placaVehiculo'  => $this->PLACAVEHICULO ?? 'N/A',

            'fIngreso'       => $this->FINGRESO ? (is_string($this->FINGRESO) ? date('Y-m-d', strtotime($this->FINGRESO)) : $this->FINGRESO->format('Y-m-d')) : 'N/A',
            'fNacimiento'    => $this->FNACIMIENTO ? (is_string($this->FNACIMIENTO) ? date('Y-m-d', strtotime($this->FNACIMIENTO)) : $this->FNACIMIENTO->format('Y-m-d')) : 'N/A',
        ];
    }
}
