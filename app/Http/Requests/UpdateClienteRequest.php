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
}
