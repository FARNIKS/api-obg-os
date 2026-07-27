<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $usuario = $request->user();

        if (!$usuario) {
            return response()->json(['error' => 'No autenticado.'], 401);
        }

        // Si el usuario es Administrador (ID_PUESTO = 1), tiene acceso total
        if ($usuario->esAdmin()) {
            return $next($request);
        }

        // Verifica si cumple con el rol requerido en la ruta
        if (!$usuario->tieneRol(...$roles)) {
            return response()->json([
                'error' => 'Acceso denegado: Se requieren permisos de administrador o evaluador para esta acción.'
            ], 403);
        }

        return $next($request);
    }
}
