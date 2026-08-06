<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ValoresEvaluacionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->ID,
            'id_evaluacion' => $this->ID_EVALUACION,
            'valor'         => $this->VALOR,
            'id_val_eva'    => $this->ID_VAL_EVA,
        ];
    }
}
