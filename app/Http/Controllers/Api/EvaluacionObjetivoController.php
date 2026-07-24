<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Objetivo;
use App\Http\Requests\StoreObjetivoRequest;
use App\Http\Resources\ObjetivoResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;

class EvaluacionObjetivoController extends Controller
{
    public function index($evaluacionId): AnonymousResourceCollection
    {
        $objetivos = Objetivo::where('ID_EVALUACION', $evaluacionId)
            ->orderBy('IDOBJEVA', 'asc')
            ->get();

        return ObjetivoResource::collection($objetivos);
    }

    public function store(StoreObjetivoRequest $request, $evaluacionId): JsonResponse
    {
        $data = $request->validated();
        $data['ID_EVALUACION'] = $evaluacionId;

        // Asignar estado por defecto si no viene en el request (1 = Activo/Borrador)
        $data['ESTADO'] = $data['ESTADO'] ?? 1;

        if (empty($data['FCREACION'])) {
            $data['FCREACION'] = now();
        }

        $maxSecuencia = Objetivo::where('ID_EVALUACION', $evaluacionId)->max('IDOBJEVA') ?? 0;
        $data['IDOBJEVA'] = $maxSecuencia + 1;

        $objetivo = Objetivo::create($data);

        return response()->json([
            'message' => 'Objetivo registrado exitosamente',
            'data'    => new ObjetivoResource($objetivo)
        ], 201);
    }

    public function destroy($evaluacionId, $id): JsonResponse
    {
        $objetivo = Objetivo::where('ID_EVALUACION', $evaluacionId)
            ->where('ID', $id)
            ->first();

        if (!$objetivo) {
            return response()->json(['message' => 'Objetivo no encontrado'], 404);
        }

        DB::transaction(function () use ($objetivo, $evaluacionId) {
            $objetivo->delete();

            $objetivosRestantes = Objetivo::where('ID_EVALUACION', $evaluacionId)
                ->orderBy('IDOBJEVA', 'asc')
                ->get();

            foreach ($objetivosRestantes as $index => $obj) {
                $obj->update(['IDOBJEVA' => $index + 1]);
            }
        });

        return response()->json(['message' => 'Objetivo eliminado y secuencia reordenada correctamente'], 200);
    }
}
