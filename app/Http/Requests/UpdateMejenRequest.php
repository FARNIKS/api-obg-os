<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMejenRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('mejen') || $this->has('MEJEN')) {
            $this->merge([
                'MEJEN' => $this->mejen ?? $this->MEJEN,
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'MEJEN' => 'sometimes|required|string',
        ];
    }

    public function messages(): array
    {
        return [
            'MEJEN.required' => 'El campo MEJEN es obligatorio.',
        ];
    }
}
