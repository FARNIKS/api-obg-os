<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMejenRequest extends FormRequest
{
    public function authorize(): bool
    {
        $usuario = $this->user();

        return $usuario && $usuario->esAdmin();
    }


    public function rules(): array
    {
        return [
            'MEJEN' => 'sometimes|required|string',
        ];
    }
    public function messages(): array
    {
        return [
            'MEJEN.required' => 'El campo MEJEN es obligatorio.',
        ];
    }
}
