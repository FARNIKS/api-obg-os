<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Puesto;
use App\Http\Requests\StorePuestoRequest;
use App\Http\Requests\UpdatePuestoRequest;
use App\Http\Resources\PuestoResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PuestoController extends Controller
{
    /**
     * Listar todos los puestos.
     */
    public function index(): AnonymousResourceCollection
    {
        $puestos = Puesto::all();
        return PuestoResource::collection($puestos);
    }

    /**
     * Crear un nuevo puesto.
     */
    public function store(StorePuestoRequest $request): JsonResponse
    {
        $puesto = Puesto::create($request->validated());

        return response()->json([
            'message' => 'Puesto creado exitosamente',
            'data'    => new PuestoResource($puesto)
        ], 201);
    }

    /**
     * Mostrar un puesto específico por ID.
     */
    public function show($id): JsonResponse
    {
        $puesto = Puesto::find($id);

        if (!$puesto) {
            return response()->json(['message' => 'Puesto no encontrado'], 404);
        }

        return response()->json([
            'data' => new PuestoResource($puesto)
        ], 200);
    }

    /**
     * Actualizar datos de un puesto.
     */
    public function update(UpdatePuestoRequest $request, $id): JsonResponse
    {
        $puesto = Puesto::find($id);

        if (!$puesto) {
            return response()->json(['message' => 'Puesto no encontrado'], 404);
        }

        $puesto->update($request->validated());

        return response()->json([
            'message' => 'Puesto actualizado exitosamente',
            'data'    => new PuestoResource($puesto)
        ], 200);
    }

    /**
     * Eliminar puesto por ID.
     */
    public function destroy($id): JsonResponse
    {
        $puesto = Puesto::find($id);

        if (!$puesto) {
            return response()->json(['message' => 'Puesto no encontrado'], 404);
        }

        $puesto->delete();

        return response()->json(['message' => 'Puesto eliminado correctamente'], 200);
    }
}
