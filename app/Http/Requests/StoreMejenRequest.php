<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMejenRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('mejen') || $this->has('MEJEN')) {
            $this->merge([
                'MEJEN' => $this->mejen ?? $this->MEJEN,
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
            'MEJEN'      => 'required|string',
            'ID_VAL_EVA' => 'nullable|integer', // Pasa a ser opcional
        ];
    }

    public function messages(): array
    {
        return [
            'MEJEN.required'    => 'El campo MEJEN es obligatorio.',
            'ID_VAL_EVA.integer' => 'El identificador debe ser numérico.',
        ];
    }
}
