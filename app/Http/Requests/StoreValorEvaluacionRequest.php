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
                'in:1,2', // 👈 Prohibimos el 3 manual porque lo gestiona automáticamente el backend
                Rule::unique('VALORES_EVALUACION', 'ID_VAL_EVA')->where(function ($query) use ($evaluacionId) {
                    return $query->where('ID_EVALUACION', $evaluacionId);
                }),
            ],
        ];

        // Validaciones dinámicas de VALOR según el tipo (1 o 2)
        switch ($idValEva) {
            case 1: // Texto (Resumen de desempeño)
                $rules['VALOR'] = 'required|string';
                break;

            case 2: // Número del 1 al 4 (Radio button de movilidad)
                $rules['VALOR'] = 'required|integer|between:1,4';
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
            'VALOR.between'        => 'El valor para la movilidad debe estar entre 1 y 4.',
            'ID_VAL_EVA.required'  => 'El tipo de valor (id_val_eva) es obligatorio.',
            'ID_VAL_EVA.integer'   => 'El tipo de valor debe ser un entero.',
            'ID_VAL_EVA.in'        => 'No está permitido registrar o manipular el identificador 3 manualmente.',
            'ID_VAL_EVA.unique'    => 'Ya existe un registro con este identificador (ID_VAL_EVA) para esta evaluación.',
        ];
    }
}
