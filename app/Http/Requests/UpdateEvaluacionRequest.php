<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;

class UpdateEvaluacionRequest extends FormRequest
{
    public function authorize(): bool
    {
        $usuario = $this->user();

        return $usuario && $usuario->esAdmin();
    }

    protected function prepareForValidation(): void
    {
        $this->merge(array_filter([
            'ID_USUARIO'  => $this->idUsuario ?? $this->ID_USUARIO,
            'ID_LIDER'    => $this->idLider ?? $this->ID_LIDER,
            'ID_AUTOR'    => $this->idAutor ?? $this->ID_AUTOR,
            'FINICIO'     => $this->fInicio ?? $this->FINICIO,
            'FFIN'        => $this->fFin ?? $this->FFIN,
            'ESTADO'      => $this->estado ?? $this->ESTADO,
            'FAprobUsr'   => $this->fAprobUsr ?? $this->FAprobUsr,
            'FAprobLider' => $this->fAprobLider ?? $this->FAprobLider,
        ], fn($value) => !is_null($value)));
    }

    public function rules(): array
    {
        // Obtenemos el ID de la evaluación desde los parámetros de la ruta
        $evaluacionId = $this->route('evaluacion') ?? $this->route('id');

        return [
            'ID_USUARIO'  => 'sometimes|required|integer|exists:USUARIOS,IDUSUARIO',
            'ID_LIDER'    => 'sometimes|required|integer|exists:USUARIOS,IDUSUARIO',
            'ID_AUTOR'    => 'nullable|integer|exists:USUARIOS,IDUSUARIO',
            'FINICIO'     => 'sometimes|required|date',
            'FFIN'        => [
                'sometimes',
                'required',
                'date',
                'after_or_equal:FINICIO',
                // Validación para evitar solapamiento excluyendo el ID actual
                function ($attribute, $value, $fail) use ($evaluacionId) {
                    $idUsuario = $this->ID_USUARIO ?? DB::table('EVALUACIONES')->where('IDEVALUACION', $evaluacionId)->value('ID_USUARIO');
                    $fInicio   = $this->FINICIO ?? DB::table('EVALUACIONES')->where('IDEVALUACION', $evaluacionId)->value('FINICIO');

                    if ($idUsuario && $fInicio) {
                        $exists = DB::table('EVALUACIONES')
                            ->where('ID_USUARIO', $idUsuario)
                            ->where('IDEVALUACION', '!=', $evaluacionId)
                            ->where(function ($query) use ($fInicio, $value) {
                                $query->whereBetween('FINICIO', [$fInicio, $value])
                                    ->orWhereBetween('FFIN', [$fInicio, $value]);
                            })
                            ->exists();

                        if ($exists) {
                            $fail('Las fechas ingresadas se solapan con otra evaluación existente del usuario.');
                        }
                    }
                }
            ],
            'ESTADO'      => 'nullable|integer',
            'FAprobUsr'   => 'nullable|date',
            'FAprobLider' => 'nullable|date',
        ];
    }
    public function messages(): array
    {
        return [
            'ID_USUARIO.required' => 'Debe seleccionar al usuario evaluado.',
            'ID_USUARIO.exists'   => 'El usuario seleccionado no es válido en el sistema.',
            'ID_LIDER.required'   => 'Debe seleccionar un líder.',
            'ID_LIDER.exists'     => 'El líder seleccionado no es válido.',
            'ID_AUTOR.exists'     => 'El autor seleccionado no es válido.',
            'FINICIO.required'    => 'La fecha de inicio es obligatoria.',
            'FINICIO.date'        => 'La fecha de inicio debe tener un formato válido.',
            'FFIN.required'       => 'La fecha de fin es obligatoria.',
            'FFIN.date'           => 'La fecha de fin debe tener un formato válido.',
            'FFIN.after_or_equal' => 'La fecha de fin debe ser posterior o igual a la fecha de inicio.',
        ];
    }
}
