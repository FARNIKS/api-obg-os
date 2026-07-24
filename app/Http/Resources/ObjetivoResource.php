<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ObjetivoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->ID,
            'idEvaluacion'  => $this->ID_EVALUACION,
            'idObjEva'      => $this->IDOBJEVA,
            'descripcion'   => $this->DESCRIPCION,
            'metasEsp'      => $this->METASESP,
            'estrategiaObj' => $this->ESTRATEGIAOBJ,
            'medidaObj'     => $this->MEDIDAOBJ,
            'statusRma'     => $this->STATUSRMA,
            'estado'        => $this->ESTADO,
            'fCreacion'     => $this->FCREACION ? $this->FCREACION->format('Y-m-d H:i:s') : null,
        ];
    }
}
