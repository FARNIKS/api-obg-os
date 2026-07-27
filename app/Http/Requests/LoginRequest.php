<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    /**
     * Determina si el usuario está autorizado para realizar esta solicitud.
     */
    public function authorize(): bool
    {
        $usuario = $this->user();

        return $usuario && $usuario->esAdmin();
    }

    /**
     * Reglas de validación aplicadas a la solicitud.
     */
    public function rules(): array
    {
        return [
            'alias'    => 'required|string',
            'password' => 'required|string',
            'domlogin' => 'required|in:1,2',
        ];
    }

    /**
     * Mensajes de error personalizados para especificar exactamente qué falta o falla.
     */
    public function messages(): array
    {
        return [
            'alias.required'    => 'El campo usuario/alias es obligatorio.',
            'password.required' => 'La contraseña es obligatoria.',
            'domlogin.required' => 'Debe especificar el tipo de dominio de acceso (domlogin).',
            'domlogin.in'       => 'El tipo de acceso seleccionado no es válido (debe ser 1: Interno o 2: Externo).',
        ];
    }
}
