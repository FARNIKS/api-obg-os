<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GuardarAutoevaluacionValoresRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'resumen_desempeno' => 'required|string',
            'movilidad'         => 'required',
            'fecha_aprobacion'  => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'resumen_desempeno.required' => 'El resumen de desempeño es obligatorio.',
            'movilidad.required'         => 'La opción de movilidad es obligatoria.',
        ];
    }
}
