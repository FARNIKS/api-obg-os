<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePuestoRequest extends FormRequest
{
    public function authorize(): bool
    {
        $usuario = $this->user();

        return $usuario && $usuario->esAdmin();
    }


    public function rules(): array
    {
        return [
            'NOMBRE' => 'sometimes|required|string|max:100',
            'ESTADO' => 'nullable|integer',
            'IDAX'   => 'nullable|string|max:10',
        ];
    }
}
