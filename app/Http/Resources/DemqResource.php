<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DemqResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->ID,
            'idEvaluacion' => $this->ID_EVALUACION,
            'demq'         => $this->DEMQ,
            'idValEva'     => $this->ID_VAL_EVA,
        ];
    }
}
