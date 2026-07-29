<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;

class StoreEvaluacionRequest extends FormRequest
{
    public function authorize(): bool
    {
        $usuario = $this->user();

        return $usuario && $usuario->esAdmin();
    }


    protected function prepareForValidation(): void
    {
        $this->merge([
            'ID_USUARIO' => $this->idUsuario ?? $this->ID_USUARIO,
            'ID_LIDER'   => $this->idLider ?? $this->ID_LIDER,
            'ID_AUTOR'   => $this->idAutor ?? $this->ID_AUTOR ?? $this->idUsuario ?? $this->ID_USUARIO,
            'FINICIO'    => $this->fInicio ?? $this->FINICIO,
            'FFIN'       => $this->fFin ?? $this->FFIN,
            'FCREACION'  => $this->fCreacion ?? $this->FCREACION ?? now()->format('Y-m-d H:i:s'),
            'ESTADO'     => $this->estado ?? $this->ESTADO ?? 1,
        ]);
    }

    public function rules(): array
    {
        return [
            'ID_USUARIO' => 'required|integer|exists:USUARIOS,ID',
            'ID_LIDER'   => 'nullable|integer|exists:USUARIOS,ID',
            'ID_AUTOR'   => 'required|integer|exists:USUARIOS,ID',
            'FINICIO'    => 'required|date',
            'FFIN'       => [
                'required',
                'date',
                'after_or_equal:FINICIO',
                function ($attribute, $value, $fail) {
                    $idUsuario = $this->input('ID_USUARIO');
                    $fInicio   = $this->input('FINICIO');

                    if ($idUsuario && $fInicio && $value) {
                        $exists = DB::table('EVALUACIONES')
                            ->where('ID_USUARIO', $idUsuario)
                            ->where(function ($query) use ($fInicio, $value) {
                                $query->whereBetween('FINICIO', [$fInicio, $value])
                                    ->orWhereBetween('FFIN', [$fInicio, $value]);
                            })
                            ->exists();

                        if ($exists) {
                            $fail('El usuario ya cuenta con una evaluación registrada dentro del rango de fechas seleccionado.');
                        }
                    }
                }
            ],
            'ESTADO'     => 'nullable|integer',
        ];
    }
    public function messages(): array
    {
        return [
            'ID_USUARIO.required'    => 'Debe seleccionar al usuario evaluado.',
            'ID_USUARIO.exists'      => 'El usuario seleccionado no existe en el sistema.',
            'ID_LIDER.exists'        => 'El líder seleccionado no es válido.',
            'ID_AUTOR.required'      => 'El autor de la evaluación es obligatorio.',
            'ID_AUTOR.exists'        => 'El autor seleccionado no es válido.',
            'FINICIO.required'       => 'La fecha de inicio es obligatoria.',
            'FINICIO.date'           => 'La fecha de inicio debe tener un formato de fecha válido.',
            'FFIN.required'          => 'La fecha de fin es obligatoria.',
            'FFIN.date'              => 'La fecha de fin debe tener un formato de fecha válido.',
            'FFIN.after_or_equal'    => 'La fecha de fin debe ser posterior o igual a la fecha de inicio.',
        ];
    }
}
