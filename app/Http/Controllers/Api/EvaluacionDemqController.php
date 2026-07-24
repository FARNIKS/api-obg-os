<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DemqEvaluacion; // Ajusta según tu modelo
use App\Http\Requests\StoreDemqRequest;
use App\Http\Requests\UpdateDemqRequest;
use App\Http\Resources\DemqResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class EvaluacionDemqController extends Controller
{
    public function index($evaluacionId): AnonymousResourceCollection
    {
        // Cambiado de 'IDEVALUACION' a 'ID_EVALUACION'
        $demqs = DemqEvaluacion::where('ID_EVALUACION', $evaluacionId)->get();
        return DemqResource::collection($demqs);
    }

    public function store(StoreDemqRequest $request, $evaluacionId): JsonResponse
    {
        $data = $request->validated();
        $data['ID_EVALUACION'] = $evaluacionId; // Corrección aquí

        $demq = DemqEvaluacion::create($data);

        return response()->json([
            'message' => 'Demostración registrada exitosamente',
            'data'    => new DemqResource($demq)
        ], 201);
    }
    public function show($evaluacionId, $id): JsonResponse
    {
        $demq = DemqEvaluacion::where('IDEVALUACION', $evaluacionId)->find($id);

        if (!$demq) {
            return response()->json(['message' => 'Registro no encontrado'], 404);
        }

        return response()->json(['data' => new DemqResource($demq)], 200);
    }

    public function update(UpdateDemqRequest $request, $evaluacionId, $id): JsonResponse
    {
        $demq = DemqEvaluacion::where('IDEVALUACION', $evaluacionId)->find($id);

        if (!$demq) {
            return response()->json(['message' => 'Registro no encontrado'], 404);
        }

        $demq->update($request->validated());

        return response()->json([
            'message' => 'Demostración actualizada exitosamente',
            'data'    => new DemqResource($demq)
        ], 200);
    }

    public function destroy($evaluacionId, $id): JsonResponse
    {
        $demq = DemqEvaluacion::where('IDEVALUACION', $evaluacionId)->find($id);

        if (!$demq) {
            return response()->json(['message' => 'Registro no encontrado'], 404);
        }

        $demq->delete();

        return response()->json(['message' => 'Registro eliminado correctamente'], 200);
    }
}
