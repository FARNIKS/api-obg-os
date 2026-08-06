<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateValorEvaluacionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('valor')) {
            $this->merge(['VALOR' => $this->valor]);
        }
    }

    public function rules(): array
    {
        return [
            'VALOR' => 'sometimes|required|string',
        ];
    }

    public function messages(): array
    {
        return [
            'VALOR.required' => 'El valor es obligatorio.',
        ];
    }
}
