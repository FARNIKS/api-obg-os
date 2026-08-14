<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GuardarRetroalimentacionLiderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'resumen_desempeno_lider' => 'required|string',
            'resumen_valores_lider'   => 'required|string',
            'calificacion'            => 'required|integer|between:1,5',
        ];
    }

    public function messages(): array
    {
        return [
            'resumen_desempeno_lider.required' => 'El resumen de desempeño vs objetivos del líder es obligatorio.',
            'resumen_valores_lider.required'   => 'El resumen sobre valores y mejoras del líder es obligatorio.',
            'calificacion.required'            => 'La calificación de desempeño es obligatoria.',
            'calificacion.integer'             => 'La calificación debe ser un valor numérico.',
            'calificacion.between'             => 'La calificación debe estar en una escala válida entre 1 y 5.',
        ];
    }
}
