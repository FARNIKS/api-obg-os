<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUsuarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        $usuario = $this->user();

        return $usuario && $usuario->esAdmin();
    }


    public function rules(): array
    {
        return [
            'NOMBRE'        => 'sometimes|required|string|max:50',
            'APELLIDO1'     => 'sometimes|required|string|max:50',
            'APELLIDO2'     => 'nullable|string|max:50',
            'CORREO'        => 'sometimes|required|email|max:50',
            'CEDULA'        => 'nullable|string|max:50',
            'ID_PUESTO'     => 'sometimes|required|integer|exists:PUESTOS,ID',
            'ID_PAIS'       => 'sometimes|required|integer|exists:PAISES,ID',
            'ID_LIDER'      => 'nullable|integer|exists:USUARIOS,ID',
            'ESTADO'        => 'nullable|integer',
            'CONTRASENA'    => 'nullable|string|min:6|max:250',
            'ALIAS'         => 'nullable|string|max:50',
            'TACCESO'       => 'nullable|integer',
            'ID_CLIENTE'    => 'nullable|integer|exists:CLIENTES,ID',
            'CORREOPER'     => 'nullable|email|max:50',
            'SEXO'          => 'nullable|string|max:2',
            'ESTATUS'       => 'nullable|string|max:10',
            'ID_GRUPO'      => 'nullable|integer|exists:GRUPOS,ID',
            'CELULAR'       => 'nullable|string|max:100',
            'TELOFICINA'    => 'nullable|string|max:100',
            'HORARIO'       => 'nullable|string|max:250',
            'DIROFICINA'    => 'nullable|string|max:500',
            'TELCASA'       => 'nullable|string|max:100',
            'TELEMERG'      => 'nullable|string|max:100',
            'DIRCASA'       => 'nullable|string|max:500',
            'FINGRESO'      => 'nullable|date',
            'FNACIMIENTO'   => 'nullable|date',
            'PADRES'        => 'nullable|string|max:200',
            'PERVISITA'     => 'nullable|string|max:20',
            'USRSDK'        => 'nullable|string|max:100',
            'PERSONLIDHP'   => 'nullable|string|max:100',
            'PERSONEMAILHP' => 'nullable|string|max:100',
            'PLACAVEHICULO' => 'nullable|string|max:200',
        ];
    }
}
