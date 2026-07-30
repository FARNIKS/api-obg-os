<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreObjetivoRequest extends FormRequest
{
    public function authorize(): bool
    {
        $usuario = $this->user();

        // Permite la ejecución si el usuario está autenticado (puedes mantener tu método esAdmin si aplica)
        return $usuario !== null;
    }

    protected function prepareForValidation(): void
    {
        // Si el request no trae un ID_AUTOR, intentamos asignarlo del usuario autenticado o por defecto 1
        $userId = $this->idAutor ?? $this->ID_AUTOR ?? optional($this->user())->ID ?? optional($this->user())->id ?? 1;

        $this->merge([
            'DESCRIPCION'   => $this->descripcion ?? $this->DESCRIPCION ?? $this->objetivo,
            'METASESP'      => $this->metasEsp ?? $this->METASESP ?? $this->meta,
            'ESTRATEGIAOBJ' => $this->estrategiaObj ?? $this->ESTRATEGIAOBJ ?? $this->estrategia,
            'MEDIDAOBJ'     => $this->medidaObj ?? $this->MEDIDAOBJ ?? $this->tiempoMed,
            'STATUSRMA'     => $this->statusRma ?? $this->STATUSRMA,
            'ID_AUTOR'      => $userId,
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
            'ID_AUTOR.exists'      => 'El autor seleccionado no es válido en la tabla de usuarios.',
        ];
    }
}
