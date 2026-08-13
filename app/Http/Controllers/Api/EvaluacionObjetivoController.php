<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Objetivo;
use App\Models\Evaluacion;
use App\Http\Requests\StoreObjetivoRequest;
use App\Http\Requests\UpdateObjetivoRequest;
use App\Http\Requests\ActualizarEstatusObjetivosRequest;
use App\Http\Resources\ObjetivoResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class EvaluacionObjetivoController extends Controller
{
    /**
     * Devuelve solo los objetivos activos (ESTADO = 1) de la evaluación.
     */
    public function index($evaluacionId): AnonymousResourceCollection
    {
        $objetivos = Objetivo::where('ID_EVALUACION', $evaluacionId)
            ->where('ESTADO', 1)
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

        $data = array_filter($request->validated(), function ($value) {
            return $value !== null;
        });

        $data['FMODIFICACION'] = now();
        $objetivo->update($data);

        return response()->json([
            'message' => 'Objetivo actualizado exitosamente',
            'data'    => new ObjetivoResource($objetivo->fresh())
        ], 200);
    }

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
            $objetivo->update([
                'ESTADO' => 0,
                'FMODIFICACION' => now()
            ]);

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

    /**
     * Guarda / actualiza únicamente la columna STATUSRMA de los objetivos.
     * Reutilizable para cualquier flujo que necesite guardar este estado sin alterar la evaluación.
     */
    public function guardarEstatus(ActualizarEstatusObjetivosRequest $request, $evaluacionId)
    {
        $objetivos = $request->validated()['objetivos'];

        foreach ($objetivos as $item) {
            // Solo actualizamos las columnas que REALMENTE existen en la BD
            Objetivo::where('ID_EVALUACION', $evaluacionId)
                ->where('ID', $item['id'])
                ->update([
                    'STATUSRMA'     => $item['STATUSRMA'],
                    'FMODIFICACION' => now(), // Si tu tabla usa esta columna
                ]);
        }

        return response()->json([
            'message' => 'Estatus RMA actualizados correctamente.'
        ], 200);
    }
}
