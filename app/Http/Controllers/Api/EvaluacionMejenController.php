<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MejenEvaluacion;
use App\Http\Requests\StoreMejenRequest;
use App\Http\Resources\MejenResource;
use Illuminate\Http\JsonResponse;

class EvaluacionMejenController extends Controller
{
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
}
