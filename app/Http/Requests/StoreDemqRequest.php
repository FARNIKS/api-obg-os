<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDemqRequest extends FormRequest
{
    public function authorize(): bool
    {
        $usuario = $this->user();

        return $usuario && $usuario->esAdmin();
    }


    protected function prepareForValidation(): void
    {
        $this->merge([
            'DEMQ'       => $this->demq ?? $this->DEMQ,
            'ID_VAL_EVA' => $this->idValEva ?? $this->ID_VAL_EVA ?? 1,
        ]);
    }

    public function rules(): array
    {
        return [
            'DEMQ'       => 'required|string',
            'ID_VAL_EVA' => 'required|integer',
        ];
    }
    public function messages(): array
    {
        return [
            'DEMQ.required'       => 'El campo DEMQ es obligatorio.',
            'ID_VAL_EVA.required' => 'El identificador de validación de evaluación es obligatorio.',
            'ID_VAL_EVA.integer'  => 'El campo de validación debe ser un número entero.',
        ];
    }
}
