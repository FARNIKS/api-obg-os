<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDemqRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('demq') || $this->has('DEMQ')) {
            $this->merge([
                'DEMQ' => $this->demq ?? $this->DEMQ,
            ]);
        }

        if ($this->has('idValEva') || $this->has('ID_VAL_EVA')) {
            $this->merge([
                'ID_VAL_EVA' => $this->idValEva ?? $this->ID_VAL_EVA,
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'DEMQ'       => 'required|string',
            'ID_VAL_EVA' => 'nullable|integer',
        ];
    }

    public function messages(): array
    {
        return [
            'DEMQ.required'      => 'El campo DEMQ es obligatorio.',
            'ID_VAL_EVA.integer' => 'El campo de validación debe ser un número entero.',
        ];
    }
}
