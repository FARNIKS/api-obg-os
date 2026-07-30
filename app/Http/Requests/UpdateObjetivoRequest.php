<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateObjetivoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Mapea y unifica las llaves provenientes de React hacia los nombres
     * EXACTOS de las columnas de la base de datos antes de validar.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'DESCRIPCION'   => $this->descripcion ?? $this->DESCRIPCION ?? $this->objetivo ?? $this->OBJETIVO,
            'METASESP'      => $this->metasEsp ?? $this->METASESP ?? $this->meta ?? $this->META,
            'ESTRATEGIAOBJ' => $this->estrategiaObj ?? $this->ESTRATEGIAOBJ ?? $this->estrategia ?? $this->ESTRATEGIA,
            'MEDIDAOBJ'     => $this->medidaObj ?? $this->MEDIDAOBJ ?? $this->tiempoMed ?? $this->TIEMPOMED,
            'STATUSRMA'     => $this->statusRma ?? $this->STATUSRMA,
        ]);
    }

    public function rules(): array
    {
        // Se validan directamente los nombres de las columnas reales en BD
        return [
            'DESCRIPCION'   => 'sometimes|required|string',
            'METASESP'      => 'nullable|string',
            'ESTRATEGIAOBJ' => 'nullable|string',
            'MEDIDAOBJ'     => 'nullable|string',
            'STATUSRMA'     => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'DESCRIPCION.required' => 'La descripción del objetivo es obligatoria.',
        ];
    }
}
