<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreValorEvaluacionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'VALOR'      => $this->valor ?? $this->VALOR,
            'ID_VAL_EVA' => $this->id_val_eva ?? $this->idValEva ?? $this->ID_VAL_EVA,
        ]);
    }

    public function rules(): array
    {
        $evaluacionId = $this->route('evaluacionId') ?? $this->route('evaluacion');
        $idValEva = $this->input('ID_VAL_EVA');

        $rules = [
            'ID_VAL_EVA' => [
                'required',
                'integer',
                'in:1,2,4,5,6',
                Rule::unique('VALORES_EVALUACION', 'ID_VAL_EVA')->where(function ($query) use ($evaluacionId) {
                    return $query->where('ID_EVALUACION', $evaluacionId);
                }),
            ],
        ];

        switch ($idValEva) {
            case 1:
                $rules['VALOR'] = 'required|string';
                break;

            case 2:
                $rules['VALOR'] = 'required|integer|between:1,4';
                break;
            case 4:
                $rules['VALOR'] = 'required|string';
                break;
            case 5:
                $rules['VALOR'] = 'required|string';
                break;

            case 6:
                $rules['VALOR'] = 'required|integer|between:1,5';
                break;

            default:
                $rules['VALOR'] = 'required|string';
                break;
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'VALOR.required'       => 'El campo valor es obligatorio.',
            'VALOR.string'         => 'El valor debe ser un texto válido.',
            'VALOR.integer'        => 'El valor seleccionado debe ser un número.',
            'VALOR.between'        => 'El rango del valor seleccionado no es válido.',
            'ID_VAL_EVA.required'  => 'El tipo de valor (id_val_eva) es obligatorio.',
            'ID_VAL_EVA.integer'   => 'El tipo de valor debe ser un entero.',
            'ID_VAL_EVA.in'        => 'No está permitido registrar o manipular los identificadores automáticos (3 o 7) manualmente.',
            'ID_VAL_EVA.unique'    => 'Ya existe un registro con este identificador (ID_VAL_EVA) para esta evaluación.',
        ];
    }
}
