<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDemqRequest extends FormRequest
{
    public function authorize(): bool
    {
        $usuario = $this->user();

        return $usuario && $usuario->esAdmin();
    }


    public function rules(): array
    {
        return [
            'DEMQ' => 'sometimes|required|string',
        ];
    }
    public function messages(): array
    {
        return [
            'DEMQ.required' => 'El campo DEMQ es obligatorio.',
        ];
    }
}
