<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePaisRequest extends FormRequest
{
    public function authorize(): bool
    {
        $usuario = $this->user();

        return $usuario && $usuario->esAdmin();
    }


    public function rules(): array
    {
        return [
            'NOMBRE' => 'required|string|max:50',
            'ESTADO' => 'nullable|integer',
        ];
    }
}
