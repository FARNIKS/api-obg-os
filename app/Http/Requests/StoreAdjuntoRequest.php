<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAdjuntoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'idRegistro' => 'required|integer',
            'tRegistro'  => 'nullable|integer',
            'idAutor'    => 'nullable|integer',
            'esPrivado'  => 'nullable',
            'esPublico'  => 'nullable',
            'adjuntos'   => 'required|array',
            'adjuntos.*' => 'file|max:512000', // Máximo 500 MB por archivo individual
        ];
    }

    public function messages(): array
    {
        return [
            'idRegistro.required' => 'El ID del registro asociado es obligatorio.',
            'adjuntos.required'   => 'Debe seleccionar al menos un archivo.',
            'adjuntos.*.file'     => 'El archivo enviado no es válido.',
            'adjuntos.*.max'      => 'Cada archivo individual no debe superar los 500 MB.',
        ];
    }
}
