<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePuestoRequest extends FormRequest
{
    public function authorize(): bool
    {
        $usuario = $this->user();

        return $usuario && $usuario->esAdmin();
    }


    public function rules(): array
    {
        return [
            'NOMBRE' => 'required|string|max:100',
            'ESTADO' => 'nullable|integer',
            'IDAX'   => 'nullable|string|max:10',
        ];
    }
    public function messages(): array
    {
        return [
            'NOMBRE.required' => 'El nombre del puesto es obligatorio.',
            'NOMBRE.max'      => 'El nombre del puesto no puede superar los 100 caracteres.',
            'IDAX.max'        => 'El identificador auxiliar (IDAX) no puede superar los 10 caracteres.',
        ];
    }
}
