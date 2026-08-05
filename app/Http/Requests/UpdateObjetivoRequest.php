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
        $dataToMerge = [];

        // Solo mapeamos el campo si viene presente en la petición
        if ($this->hasAny(['descripcion', 'DESCRIPCION', 'objetivo', 'OBJETIVO'])) {
            $dataToMerge['DESCRIPCION'] = $this->descripcion ?? $this->DESCRIPCION ?? $this->objetivo ?? $this->OBJETIVO;
        }

        if ($this->hasAny(['metasEsp', 'METASESP', 'meta', 'META'])) {
            $dataToMerge['METASESP'] = $this->metasEsp ?? $this->METASESP ?? $this->meta ?? $this->META;
        }

        if ($this->hasAny(['estrategiaObj', 'ESTRATEGIAOBJ', 'estrategia', 'ESTRATEGIA'])) {
            $dataToMerge['ESTRATEGIAOBJ'] = $this->estrategiaObj ?? $this->ESTRATEGIAOBJ ?? $this->estrategia ?? $this->ESTRATEGIA;
        }

        if ($this->hasAny(['medidaObj', 'MEDIDAOBJ', 'tiempoMed', 'TIEMPOMED'])) {
            $dataToMerge['MEDIDAOBJ'] = $this->medidaObj ?? $this->MEDIDAOBJ ?? $this->tiempoMed ?? $this->TIEMPOMED;
        }

        if ($this->hasAny(['statusRma', 'STATUSRMA'])) {
            $dataToMerge['STATUSRMA'] = $this->statusRma ?? $this->STATUSRMA;
        }

        if (!empty($dataToMerge)) {
            $this->merge($dataToMerge);
        }
    }

    public function rules(): array
    {
        // Se validan directamente los nombres de las columnas reales en BD
        return [
            'DESCRIPCION'   => 'sometimes|nullable|string',
            'METASESP'      => 'sometimes|nullable|string',
            'ESTRATEGIAOBJ' => 'sometimes|nullable|string',
            'MEDIDAOBJ'     => 'sometimes|nullable|string',
            'STATUSRMA'     => 'sometimes|nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'DESCRIPCION.string' => 'La descripción debe ser una cadena de texto válida.',
        ];
    }
}
