<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Maneja una solicitud entrante validando los roles del usuario.
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $usuario = $request->user();

        if (!$usuario) {
            return response()->json(['error' => 'No autenticado.'], 401);
        }

        // Si el usuario es administrador, tiene pase libre según tu lógica del modelo
        if ($usuario->esAdmin()) {
            return $next($request);
        }

        // Valida si el usuario posee alguno de los roles requeridos en la ruta
        if (!$usuario->tieneRol(...$roles)) {
            return response()->json([
                'error' => 'Acceso denegado: No cuentas con los permisos necesarios para esta acción.'
            ], 403);
        }

        return $next($request);
    }
}
