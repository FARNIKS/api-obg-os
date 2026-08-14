<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUsuarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        $usuario = $this->user();

        return $usuario && $usuario->esAdmin();
    }

    public function rules(): array
    {
        return [
            'NOMBRE'        => 'required|string|max:50',
            'APELLIDO1'     => 'required|string|max:50',
            'APELLIDO2'     => 'nullable|string|max:50',
            'CORREO'        => 'required|email|max:50',
            'CEDULA'        => 'nullable|string|max:50',
            'ID_PUESTO'     => 'required|integer|exists:PUESTOS,ID',
            'ID_PAIS'       => 'required|integer|exists:PAISES,ID',
            'ID_LIDER'      => 'nullable|integer|exists:USUARIOS,ID',
            'ESTADO'        => 'nullable|integer',

            'ROL' => 'required|string|in:admin,lider,colaborador',
            'CONTRASENA'    => 'required_if:TACCESO,2|nullable|string|min:6|max:250',
            'ALIAS'         => 'nullable|string|max:50|unique:USUARIOS,ALIAS',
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
            'PLACAVEHICULO' => 'nullable|string|max:200',
            'FINGRESO'      => 'nullable|date',
            'FNACIMIENTO'   => 'nullable|date',
            'PADRES'        => 'nullable|string|max:200',
            'PERVISITA'     => 'nullable|string|max:20',
            'USRSDK'        => 'nullable|string|max:100',
            'PERSONLIDHP'   => 'nullable|string|max:100',
            'PERSONEMAILHP' => 'nullable|string|max:100',
        ];
    }

    public function messages(): array
    {
        return [
            'ALIAS.unique' => 'El alias ingresado ya se encuentra registrado en el sistema. Por favor, elija otro.',
            'CORREO.required' => 'El correo institucional es obligatorio.',
            'CORREO.email' => 'Debe ingresar una dirección de correo electrónico válida.',
            'CONTRASENA.required_if' => 'La contraseña es obligatoria para los usuarios externos.',
            'ID_PUESTO.exists' => 'El puesto seleccionado no es válido.',
            'ID_PAIS.exists' => 'El país seleccionado no es válido.',
        ];
    }
}
