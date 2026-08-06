<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDemqRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('demq') || $this->has('DEMQ')) {
            $this->merge([
                'DEMQ' => $this->demq ?? $this->DEMQ,
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'DEMQ' => 'sometimes|required|string',
        ];
    }

    public function messages(): array
    {
        return [
            'DEMQ.required' => 'El campo DEMQ es obligatorio.',
        ];
    }
}
