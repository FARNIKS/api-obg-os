<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePaisRequest extends FormRequest
{
    public function authorize(): bool
    {
        $usuario = $this->user();

        return $usuario && $usuario->esAdmin();
    }

    public function rules(): array
    {
        return [
            'NOMBRE' => 'sometimes|required|string|max:50',
            'ESTADO' => 'nullable|integer',
        ];
    }
    public function messages(): array
    {
        return [
            'NOMBRE.required' => 'El nombre del país es obligatorio.',
            'NOMBRE.max'      => 'El nombre del país no puede superar los 50 caracteres.',
        ];
    }
}
