<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Usuario;
use App\Http\Requests\StoreUsuarioRequest;
use App\Http\Requests\UpdateUsuarioRequest;
use App\Http\Resources\UsuarioResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class UsuarioController extends Controller
{
    /**
     * Listar usuarios con opción de incluir relaciones.
     */
    public function index(): AnonymousResourceCollection
    {
        $usuarios = Usuario::with(['puesto', 'pais', 'grupo', 'cliente', 'lider'])->get();
        return UsuarioResource::collection($usuarios);
    }

    /**
     * Crear un nuevo usuario.
     */
    public function store(StoreUsuarioRequest $request): JsonResponse
    {
        $data = $request->validated();

        // Encriptar contraseña si viene en la petición
        if (isset($data['CONTRASENA'])) {
            $data['CONTRASENA'] = bcrypt($data['CONTRASENA']);
        }

        $usuario = Usuario::create($data);

        return response()->json([
            'message' => 'Usuario creado exitosamente',
            'data'    => new UsuarioResource($usuario->load(['puesto', 'pais', 'grupo', 'cliente']))
        ], 201);
    }

    /**
     * Mostrar un usuario en específico por su ID.
     */
    public function show($id): JsonResponse
    {
        $usuario = Usuario::with(['puesto', 'pais', 'grupo', 'cliente', 'lider'])->find($id);

        if (!$usuario) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }

        return response()->json([
            'data' => new UsuarioResource($usuario)
        ], 200);
    }

    /**
     * Actualizar datos de un usuario.
     */
    public function update(UpdateUsuarioRequest $request, $id): JsonResponse
    {
        $usuario = Usuario::find($id);

        if (!$usuario) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }

        $data = $request->validated();

        if (isset($data['CONTRASENA']) && !empty($data['CONTRASENA'])) {
            $data['CONTRASENA'] = bcrypt($data['CONTRASENA']);
        } else {
            unset($data['CONTRASENA']);
        }

        $usuario->update($data);

        return response()->json([
            'message' => 'Usuario actualizado exitosamente',
            'data'    => new UsuarioResource($usuario->fresh(['puesto', 'pais', 'grupo', 'cliente']))
        ], 200);
    }

    /**
     * Eliminar usuario por ID.
     */
    public function destroy($id): JsonResponse
    {
        $usuario = Usuario::find($id);

        if (!$usuario) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }

        $usuario->delete();

        return response()->json(['message' => 'Usuario eliminado correctamente'], 200);
    }
}
