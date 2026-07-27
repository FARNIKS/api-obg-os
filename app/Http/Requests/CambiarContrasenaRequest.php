<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CambiarContrasenaRequest extends FormRequest
{
    public function authorize(): bool
    {
        $usuario = $this->user();

        return $usuario && $usuario->esAdmin();
    }

    public function rules(): array
    {
        return [
            'alias'            => 'required|string',
            'current_password' => 'required|string',
            'new_password'     => 'required|string|min:6|confirmed',
        ];
    }

    public function messages(): array
    {
        return [
            'alias.required'            => 'El campo usuario/alias es obligatorio.',
            'current_password.required' => 'Debe ingresar su contraseña actual.',
            'new_password.required'     => 'Debe ingresar la nueva contraseña.',
            'new_password.min'          => 'La nueva contraseña debe tener al menos :min caracteres.',
            'new_password.confirmed'    => 'La confirmación de la nueva contraseña no coincide.',
        ];
    }
}
