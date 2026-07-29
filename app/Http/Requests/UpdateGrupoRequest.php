<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateGrupoRequest extends FormRequest
{
    public function authorize(): bool
    {
        $usuario = $this->user();

        return $usuario && $usuario->esAdmin();
    }


    public function rules(): array
    {
        return [
            'NOMBRE' => 'sometimes|required|string|max:100',
            'ESTADO' => 'nullable|integer',
            'IDAX'   => 'nullable|string|max:10',
        ];
    }
    public function messages(): array
    {
        return [
            'NOMBRE.required' => 'El nombre del grupo es obligatorio.',
            'NOMBRE.max'      => 'El nombre no puede superar los 100 caracteres.',
            'IDAX.max'        => 'El campo IDAX no puede superar los 10 caracteres.',
        ];
    }
}
