<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateObjetivoRequest extends FormRequest
{
    public function authorize(): bool
    {
        $usuario = $this->user();

        return $usuario && $usuario->esAdmin();
    }


    public function rules(): array
    {
        return [
            'OBJETIVO'   => 'sometimes|required|string',
            'META'       => 'nullable|string',
            'ESTRATEGIA' => 'nullable|string',
            'TIEMPOMED'  => 'nullable|string',
            'STATUSRMA'  => 'nullable|integer',
        ];
    }
    public function messages(): array
    {
        return [
            'OBJETIVO.required' => 'La descripción del objetivo es obligatoria.',
        ];
    }
}
