<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Grupo;
use App\Http\Requests\StoreGrupoRequest;
use App\Http\Requests\UpdateGrupoRequest;
use App\Http\Resources\GrupoResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class GrupoController extends Controller
{
    /**
     * Listar todos los grupos.
     */
    public function index(): AnonymousResourceCollection
    {
        $grupos = Grupo::all();
        return GrupoResource::collection($grupos);
    }

    /**
     * Crear un nuevo grupo.
     */
    public function store(StoreGrupoRequest $request): JsonResponse
    {
        $grupo = Grupo::create($request->validated());

        return response()->json([
            'message' => 'Grupo creado exitosamente',
            'data'    => new GrupoResource($grupo)
        ], 201);
    }

    /**
     * Mostrar un grupo específico.
     */
    public function show($id): JsonResponse
    {
        $grupo = Grupo::find($id);

        if (!$grupo) {
            return response()->json(['message' => 'Grupo no encontrado'], 404);
        }

        return response()->json([
            'data' => new GrupoResource($grupo)
        ], 200);
    }

    /**
     * Actualizar un grupo.
     */
    public function update(UpdateGrupoRequest $request, $id): JsonResponse
    {
        $grupo = Grupo::find($id);

        if (!$grupo) {
            return response()->json(['message' => 'Grupo no encontrado'], 404);
        }

        $grupo->update($request->validated());

        return response()->json([
            'message' => 'Grupo actualizado exitosamente',
            'data'    => new GrupoResource($grupo)
        ], 200);
    }

    /**
     * Eliminar un grupo por ID.
     */
    public function destroy($id): JsonResponse
    {
        $grupo = Grupo::find($id);

        if (!$grupo) {
            return response()->json(['message' => 'Grupo no encontrado'], 404);
        }

        $grupo->delete();

        return response()->json(['message' => 'Grupo eliminado correctamente'], 200);
    }
}
