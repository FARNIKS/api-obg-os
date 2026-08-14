<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\ValorEvaluacion;

class UpdateValorEvaluacionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('valor')) {
            $this->merge(['VALOR' => $this->valor]);
        }
    }

    public function rules(): array
    {
        $evaluacionId = $this->route('evaluacionId') ?? $this->route('evaluacion');
        $valorId = $this->route('id') ?? $this->route('valor');

        // Consultamos el registro existente para conocer su ID_VAL_EVA
        $valorEvaluacion = ValorEvaluacion::where('ID_EVALUACION', $evaluacionId)
            ->where('ID', $valorId)
            ->first();

        $idValEva = $valorEvaluacion ? $valorEvaluacion->ID_VAL_EVA : null;

        $rules = [
            'VALOR' => 'sometimes|required',
        ];

        // Validaciones dinámicas según el tipo de ID_VAL_EVA que se está actualizando
        switch ($idValEva) {
            case 1:
                $rules['VALOR'] = 'required|string';
                break;
            case 4:
                $rules['VALOR'] = 'required|string';
                break;
            case 5:
                $rules['VALOR'] = 'sometimes|required|string';
                break;

            case 2:
                $rules['VALOR'] = 'sometimes|required|integer|between:1,4';
                break;

            case 6:
                $rules['VALOR'] = 'sometimes|required|integer|between:1,5';
                break;

            default:
                $rules['VALOR'] = 'sometimes|required|string';
                break;
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'VALOR.required'  => 'El campo valor es obligatorio.',
            'VALOR.string'    => 'El valor debe ser un texto válido.',
            'VALOR.integer'   => 'El valor seleccionado debe ser un número.',
            'VALOR.between'   => 'El rango del valor seleccionado no es válido.',
        ];
    }
}
