<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePaisRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'NOMBRE' => 'sometimes|required|string|max:50',
            'ESTADO' => 'nullable|integer',
        ];
    }
}
