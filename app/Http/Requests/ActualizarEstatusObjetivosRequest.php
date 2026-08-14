<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ActualizarEstatusObjetivosRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Prepara y mapea las llaves que vienen desde el frontend (React)
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('objetivos') && is_array($this->objetivos)) {
            $objetivosMapeados = array_map(function ($item) {
                return [
                    'id'        => $item['id'] ?? $item['ID'] ?? null,
                    'STATUSRMA' => $item['estatus'] ?? $item['statusRma'] ?? $item['STATUSRMA'] ?? $item['status'] ?? null,
                    'comentario' => $item['comentario'] ?? $item['COMENTARIO'] ?? null,
                ];
            }, $this->objetivos);

            $this->merge(['objetivos' => $objetivosMapeados]);
        }
    }

    public function rules(): array
    {
        return [
            'objetivos'            => 'required|array|min:1',
            // ⚠️ REMPLAZA 'OBJETIVOS' POR EL NOMBRE REAL DE TU TABLA EN SQL SERVER (ej: OBJETIVOS)
            'objetivos.*.id'       => 'required|integer|exists:OBJETIVOS,ID',
            'objetivos.*.STATUSRMA' => 'nullable|string',
            'objetivos.*.comentario' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'objetivos.required'     => 'Debe enviar al menos un objetivo para actualizar.',
            'objetivos.*.id.required' => 'El ID del objetivo es obligatorio.',
            'objetivos.*.id.exists'   => 'Uno de los objetivos especificados no existe.',
        ];
    }
}
