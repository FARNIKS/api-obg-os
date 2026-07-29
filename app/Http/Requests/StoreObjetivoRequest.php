<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreObjetivoRequest extends FormRequest
{
    public function authorize(): bool
    {
        $usuario = $this->user();

        return $usuario && $usuario->esAdmin();
    }


    protected function prepareForValidation(): void
    {
        $this->merge([
            'DESCRIPCION'   => $this->descripcion ?? $this->DESCRIPCION ?? $this->objetivo,
            'METASESP'      => $this->metasEsp ?? $this->METASESP ?? $this->meta,
            'ESTRATEGIAOBJ' => $this->estrategiaObj ?? $this->ESTRATEGIAOBJ ?? $this->estrategia,
            'MEDIDAOBJ'     => $this->medidaObj ?? $this->MEDIDAOBJ ?? $this->tiempoMed,
            'STATUSRMA'     => $this->statusRma ?? $this->STATUSRMA,
            'ID_AUTOR'      => $this->idAutor ?? $this->ID_AUTOR ?? 1, // Usuario autor
            'FCREACION'     => now()->format('Y-m-d H:i:s'),
        ]);
    }

    public function rules(): array
    {
        return [
            'DESCRIPCION'   => 'required|string',
            'METASESP'      => 'nullable|string',
            'ESTRATEGIAOBJ' => 'nullable|string',
            'MEDIDAOBJ'     => 'nullable|string',
            'STATUSRMA'     => 'nullable|string',
            'ID_AUTOR'      => 'required|integer|exists:USUARIOS,ID',
        ];
    }
    public function messages(): array
    {
        return [
            'DESCRIPCION.required' => 'La descripción del objetivo es obligatoria.',
            'ID_AUTOR.required'    => 'El autor del objetivo es obligatorio.',
            'ID_AUTOR.exists'      => 'El autor seleccionado no es válido.',
        ];
    }
}
