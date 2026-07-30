<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Objetivo;
use App\Http\Requests\StoreObjetivoRequest;
use App\Http\Requests\UpdateObjetivoRequest;
use App\Http\Resources\ObjetivoResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;

class EvaluacionObjetivoController extends Controller
{
    /**
     * Devuelve solo los objetivos activos (ESTADO = 1) de la evaluación.
     */
    public function index($evaluacionId): AnonymousResourceCollection
    {
        $objetivos = Objetivo::where('ID_EVALUACION', $evaluacionId)
            ->where('ESTADO', 1) // Filtra únicamente los activos
            ->orderBy('IDOBJEVA', 'asc')
            ->get();

        return ObjetivoResource::collection($objetivos);
    }

    public function store(StoreObjetivoRequest $request, $evaluacionId): JsonResponse
    {
        if (empty($evaluacionId) || $evaluacionId === 'null' || !is_numeric($evaluacionId)) {
            return response()->json([
                'message' => 'El identificador de la evaluación es inválido o no ha sido guardado todavía.'
            ], 422);
        }

        $data = $request->validated();
        $data['ID_EVALUACION'] = $evaluacionId;
        $data['ESTADO'] = $data['ESTADO'] ?? 1;

        if (empty($data['FCREACION'])) {
            $data['FCREACION'] = now();
        }

        // Calcula el siguiente secuencial considerando solo los activos
        $maxSecuencia = Objetivo::where('ID_EVALUACION', $evaluacionId)
            ->where('ESTADO', 1)
            ->max('IDOBJEVA') ?? 0;

        $data['IDOBJEVA'] = $maxSecuencia + 1;

        $objetivo = Objetivo::create($data);

        return response()->json([
            'message' => 'Objetivo registrado exitosamente',
            'data'    => new ObjetivoResource($objetivo)
        ], 201);
    }

    public function update(UpdateObjetivoRequest $request, $evaluacionId, $id): JsonResponse
    {
        if (empty($evaluacionId) || $evaluacionId === 'null' || !is_numeric($evaluacionId)) {
            return response()->json([
                'message' => 'El identificador de la evaluación es inválido.'
            ], 422);
        }

        $objetivo = Objetivo::where('ID_EVALUACION', $evaluacionId)
            ->where('ID', $id)
            ->where('ESTADO', 1)
            ->first();

        if (!$objetivo) {
            return response()->json([
                'message' => 'Objetivo no encontrado o inactivo.'
            ], 404);
        }

        // Obtener solo los campos validados y limpiar nulos accidentales
        $data = array_filter($request->validated(), function ($value) {
            return $value !== null;
        });

        // Asignar fecha de modificación automáticamente
        $data['FMODIFICACION'] = now();

        // Actualizar el modelo
        $objetivo->update($data);

        return response()->json([
            'message' => 'Objetivo actualizado exitosamente',
            'data'    => new ObjetivoResource($objetivo->fresh())
        ], 200);
    }

    /**
     * En lugar de borrar físicamente de la DB, deshabilita el objetivo (ESTADO = 0)
     * y reordena la secuencia de los activos restantes.
     */
    public function destroy($evaluacionId, $id): JsonResponse
    {
        $objetivo = Objetivo::where('ID_EVALUACION', $evaluacionId)
            ->where('ID', $id)
            ->where('ESTADO', 1)
            ->first();

        if (!$objetivo) {
            return response()->json(['message' => 'Objetivo no encontrado o ya inactivo'], 404);
        }

        DB::transaction(function () use ($objetivo, $evaluacionId) {
            // Eliminación lógica: cambiar el estado a 0 e inhabilitar
            $objetivo->update([
                'ESTADO' => 0,
                'FMODIFICACION' => now()
            ]);

            // Reordenar la secuencia (IDOBJEVA) únicamente para los objetivos que siguen activos
            $objetivosActivos = Objetivo::where('ID_EVALUACION', $evaluacionId)
                ->where('ESTADO', 1)
                ->orderBy('IDOBJEVA', 'asc')
                ->get();

            foreach ($objetivosActivos as $index => $obj) {
                $obj->update(['IDOBJEVA' => $index + 1]);
            }
        });

        return response()->json([
            'message' => 'Objetivo inhabilitado y secuencia reordenada correctamente'
        ], 200);
    }
}
