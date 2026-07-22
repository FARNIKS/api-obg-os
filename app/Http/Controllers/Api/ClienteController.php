<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use App\Http\Requests\StoreClienteRequest;
use App\Http\Requests\UpdateClienteRequest;
use App\Http\Resources\ClienteResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ClienteController extends Controller
{
    /**
     * Listar todos los clientes con sus relaciones.
     */
    public function index(): AnonymousResourceCollection
    {
        $clientes = Cliente::with(['pais', 'supervisor'])->get();
        return ClienteResource::collection($clientes);
    }

    /**
     * Crear un nuevo cliente.
     */
    public function store(StoreClienteRequest $request): JsonResponse
    {
        $cliente = Cliente::create($request->validated());

        return response()->json([
            'message' => 'Cliente creado exitosamente',
            'data'    => new ClienteResource($cliente->load(['pais', 'supervisor']))
        ], 201);
    }

    /**
     * Mostrar un cliente específico por ID.
     */
    public function show($id): JsonResponse
    {
        $cliente = Cliente::with(['pais', 'supervisor'])->find($id);

        if (!$cliente) {
            return response()->json(['message' => 'Cliente no encontrado'], 404);
        }

        return response()->json([
            'data' => new ClienteResource($cliente)
        ], 200);
    }

    /**
     * Actualizar datos de un cliente.
     */
    public function update(UpdateClienteRequest $request, $id): JsonResponse
    {
        $cliente = Cliente::find($id);

        if (!$cliente) {
            return response()->json(['message' => 'Cliente no encontrado'], 404);
        }

        $cliente->update($request->validated());

        return response()->json([
            'message' => 'Cliente actualizado exitosamente',
            'data'    => new ClienteResource($cliente->fresh(['pais', 'supervisor']))
        ], 200);
    }

    /**
     * Eliminar cliente por ID.
     */
    public function destroy($id): JsonResponse
    {
        $cliente = Cliente::find($id);

        if (!$cliente) {
            return response()->json(['message' => 'Cliente no encontrado'], 404);
        }

        $cliente->delete();

        return response()->json(['message' => 'Cliente eliminado correctamente'], 200);
    }
}
