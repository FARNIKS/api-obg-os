<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MejenEvaluacion;
use App\Http\Requests\StoreMejenRequest;
use App\Http\Requests\UpdateMejenRequest;
use App\Http\Resources\MejenResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class EvaluacionMejenController extends Controller
{
    /**
     * GET /v1/evaluaciones/{evaluacionId}/mejoras
     * Listar todas las oportunidades de mejora de una evaluación.
     */
    public function index($evaluacionId): AnonymousResourceCollection
    {
        $mejoras = MejenEvaluacion::where('ID_EVALUACION', $evaluacionId)->get();

        return MejenResource::collection($mejoras);
    }

    /**
     * POST /v1/evaluaciones/{evaluacionId}/mejoras
     * Registrar una nueva oportunidad de mejora.
     */
    public function store(StoreMejenRequest $request, $evaluacionId): JsonResponse
    {
        $data = $request->validated();
        $data['ID_EVALUACION'] = $evaluacionId;

        $mejen = MejenEvaluacion::create($data);

        return response()->json([
            'message' => 'Oportunidad de mejora registrada exitosamente',
            'data'    => new MejenResource($mejen)
        ], 201);
    }

    /**
     * GET /v1/evaluaciones/{evaluacionId}/mejoras/{id}
     * Obtener una oportunidad de mejora específica.
     */
    public function show($evaluacionId, $id): MejenResource
    {
        $mejen = MejenEvaluacion::where('ID_EVALUACION', $evaluacionId)
            ->where('ID', $id)
            ->firstOrFail();

        return new MejenResource($mejen);
    }

    /**
     * PUT/PATCH /v1/evaluaciones/{evaluacionId}/mejoras/{id}
     * Actualizar una oportunidad de mejora existente.
     */
    public function update(UpdateMejenRequest $request, $evaluacionId, $id): JsonResponse
    {
        $mejen = MejenEvaluacion::where('ID_EVALUACION', $evaluacionId)
            ->where('ID', $id)
            ->firstOrFail();

        $mejen->update($request->validated());

        return response()->json([
            'message' => 'Oportunidad de mejora actualizada exitosamente',
            'data'    => new MejenResource($mejen->fresh())
        ], 200);
    }

    /**
     * DELETE /v1/evaluaciones/{evaluacionId}/mejoras/{id}
     * Eliminar una oportunidad de mejora.
     */
    public function destroy($evaluacionId, $id): JsonResponse
    {
        $mejen = MejenEvaluacion::where('ID_EVALUACION', $evaluacionId)
            ->where('ID', $id)
            ->firstOrFail();

        $mejen->delete();

        return response()->json([
            'message' => 'Oportunidad de mejora eliminada exitosamente'
        ], 200);
    }
}
