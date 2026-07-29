<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMejenRequest extends FormRequest
{
    public function authorize(): bool
    {
        $usuario = $this->user();

        return $usuario && $usuario->esAdmin();
    }


    protected function prepareForValidation(): void
    {
        $this->merge([
            'MEJEN'      => $this->mejen ?? $this->MEJEN,
            'ID_VAL_EVA' => $this->idValEva ?? $this->ID_VAL_EVA ?? 1,
        ]);
    }

    public function rules(): array
    {
        return [
            'MEJEN'      => 'required|string',
            'ID_VAL_EVA' => 'required|integer',
        ];
    }
    public function messages(): array
    {
        return [
            'MEJEN.required'      => 'El campo MEJEN es obligatorio.',
            'ID_VAL_EVA.required' => 'El identificador de evaluación es obligatorio.',
            'ID_VAL_EVA.integer'  => 'El identificador debe ser numérico.',
        ];
    }
}
