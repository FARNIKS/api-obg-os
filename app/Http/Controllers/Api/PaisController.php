<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pais;
use App\Http\Requests\StorePaisRequest;
use App\Http\Requests\UpdatePaisRequest;
use App\Http\Resources\PaisResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PaisController extends Controller
{
    /**
     * Listar todos los países.
     */
    public function index(): AnonymousResourceCollection
    {
        $paises = Pais::where('ESTADO', 1)->get();
        return PaisResource::collection($paises);
    }

    /**
     * Crear un nuevo país.
     */
    public function store(StorePaisRequest $request): JsonResponse
    {
        $pais = Pais::create($request->validated());

        return response()->json([
            'message' => 'País creado exitosamente',
            'data'    => new PaisResource($pais)
        ], 201);
    }

    /**
     * Mostrar un país en específico.
     */
    public function show($id): JsonResponse
    {
        $pais = Pais::find($id);

        if (!$pais) {
            return response()->json(['message' => 'País no encontrado'], 404);
        }

        return response()->json([
            'data' => new PaisResource($pais)
        ], 200);
    }

    /**
     * Actualizar datos de un país.
     */
    public function update(UpdatePaisRequest $request, $id): JsonResponse
    {
        $pais = Pais::find($id);

        if (!$pais) {
            return response()->json(['message' => 'País no encontrado'], 404);
        }

        $pais->update($request->validated());

        return response()->json([
            'message' => 'País actualizado exitosamente',
            'data'    => new PaisResource($pais)
        ], 200);
    }

    /**
     * Eliminar un país por ID.
     */
    public function destroy($id): JsonResponse
    {
        $pais = Pais::find($id);

        if (!$pais) {
            return response()->json(['message' => 'País no encontrado'], 404);
        }

        // Cambiamos el estado a 0 en lugar de eliminar el registro
        $pais->ESTADO = 0;
        $pais->save();

        return response()->json([
            'message' => 'País desactivado correctamente'
        ], 200);
    }
}
