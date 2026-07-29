<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateClienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        $usuario = $this->user();

        return $usuario && $usuario->esAdmin();
    }

    public function rules(): array
    {
        return [
            'NOMBRE'      => 'sometimes|required|string|max:250',
            'ID_PAIS'     => 'sometimes|required|integer|exists:PAISES,ID',
            'CONTACTO'    => 'nullable|string|max:150',
            'PUESTO'      => 'nullable|string|max:150',
            'CELULAR'     => 'nullable|string|max:50',
            'TELOFICINA'  => 'nullable|string|max:50',
            'CORREO'      => 'nullable|email|max:150',
            'ID_SUP'      => 'sometimes|required|integer|exists:USUARIOS,ID',
            'OBSERVACION' => 'nullable|string|max:500',
            'ESTADO'      => 'nullable|integer',
        ];
    }
    public function messages(): array
    {
        return [
            'NOMBRE.required'     => 'El nombre del cliente es obligatorio.',
            'NOMBRE.max'          => 'El nombre no puede superar los 250 caracteres.',
            'ID_PAIS.required'    => 'Debe seleccionar un país.',
            'ID_PAIS.exists'      => 'El país seleccionado no es válido.',
            'CONTACTO.max'        => 'El contacto no puede superar los 150 caracteres.',
            'PUESTO.max'          => 'El puesto no puede superar los 150 caracteres.',
            'CELULAR.max'         => 'El celular no puede superar los 50 caracteres.',
            'TELOFICINA.max'      => 'El teléfono de oficina no puede superar los 50 caracteres.',
            'CORREO.email'        => 'Debe ingresar una dirección de correo electrónico válida.',
            'CORREO.max'          => 'El correo no puede superar los 150 caracteres.',
            'ID_SUP.required'     => 'Debe asignar un supervisor.',
            'ID_SUP.exists'       => 'El supervisor seleccionado no es válido.',
            'OBSERVACION.max'     => 'La observación no puede superar los 500 caracteres.',
        ];
    }
}
