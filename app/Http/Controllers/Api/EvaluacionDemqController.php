<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DemqEvaluacion;
use App\Http\Requests\StoreDemqRequest;
use App\Http\Requests\UpdateDemqRequest;
use App\Http\Resources\DemqResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class EvaluacionDemqController extends Controller
{
    /**
     * GET /v1/evaluaciones/{evaluacionId}/demostraciones
     */
    public function index($evaluacionId): AnonymousResourceCollection
    {
        $demqs = DemqEvaluacion::where('ID_EVALUACION', $evaluacionId)->get();

        return DemqResource::collection($demqs);
    }

    /**
     * POST /v1/evaluaciones/{evaluacionId}/demostraciones
     */
    public function store(StoreDemqRequest $request, $evaluacionId): JsonResponse
    {
        $data = $request->validated();
        $data['ID_EVALUACION'] = $evaluacionId;

        $demq = DemqEvaluacion::create($data);

        return response()->json([
            'message' => 'Demostración registrada exitosamente',
            'data'    => new DemqResource($demq)
        ], 201);
    }

    /**
     * GET /v1/evaluaciones/{evaluacionId}/demostraciones/{id}
     */
    public function show($evaluacionId, $id): DemqResource
    {
        $demq = DemqEvaluacion::where('ID_EVALUACION', $evaluacionId)
            ->where('ID', $id)
            ->firstOrFail();

        return new DemqResource($demq);
    }

    /**
     * PUT/PATCH /v1/evaluaciones/{evaluacionId}/demostraciones/{id}
     */
    public function update(UpdateDemqRequest $request, $evaluacionId, $id): JsonResponse
    {
        $demq = DemqEvaluacion::where('ID_EVALUACION', $evaluacionId)
            ->where('ID', $id)
            ->firstOrFail();

        $demq->update($request->validated());

        return response()->json([
            'message' => 'Demostración actualizada exitosamente',
            'data'    => new DemqResource($demq->fresh())
        ], 200);
    }

    /**
     * DELETE /v1/evaluaciones/{evaluacionId}/demostraciones/{id}
     */
    public function destroy($evaluacionId, $id): JsonResponse
    {
        $demq = DemqEvaluacion::where('ID_EVALUACION', $evaluacionId)
            ->where('ID', $id)
            ->firstOrFail();

        $demq->delete();

        return response()->json([
            'message' => 'Demostración eliminada exitosamente'
        ], 200);
    }
}
