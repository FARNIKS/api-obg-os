<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Api\UsuarioController;
use App\Http\Controllers\Api\PaisController;
use App\Http\Controllers\Api\GrupoController;
use App\Http\Controllers\Api\ClienteController;
use App\Http\Controllers\Api\PuestoController;
use App\Http\Controllers\Api\EvaluacionController;
use App\Http\Controllers\Api\EvaluacionObjetivoController;
use App\Http\Controllers\Api\EvaluacionDemqController;
use App\Http\Controllers\Api\EvaluacionMejenController;
use App\Http\Resources\UsuarioResource;

/*
|--------------------------------------------------------------------------
| API Routes - Versión 1.0
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {

    // ----------------------------------------------------------------------
    // 1. Autenticación y Recuperación de Contraseña (Públicas)
    // ----------------------------------------------------------------------
    Route::post('login', [AuthController::class, 'login']);
    Route::post('cambiar-contrasena', [AuthController::class, 'cambiarContrasena']);
    Route::post('solicitar-reset-password', [AuthController::class, 'solicitarResetPassword']);
    Route::post('resetear-contrasena', [AuthController::class, 'resetearContrasena']);

    // ----------------------------------------------------------------------
    // 2. Rutas Protegidas por Sanctum
    // ----------------------------------------------------------------------
    Route::middleware('auth:sanctum')->group(function () {

        // Perfil y Sesión
        Route::get('user', fn(Request $request) => new UsuarioResource($request->user()));
        Route::post('logout', [AuthController::class, 'logout']);

        // ------------------------------------------------------------------
        // Consultas Generales / Catálogos (GET)
        // ------------------------------------------------------------------
        Route::get('puestos', [PuestoController::class, 'index']);
        Route::get('puestos/{puesto}', [PuestoController::class, 'show']);

        Route::get('clientes', [ClienteController::class, 'index']);
        Route::get('clientes/{cliente}', [ClienteController::class, 'show']);

        Route::get('paises', [PaisController::class, 'index']);
        Route::get('paises/{pais}', [PaisController::class, 'show']);

        Route::get('grupos', [GrupoController::class, 'index']);
        Route::get('grupos/{grupo}', [GrupoController::class, 'show']);

        // Mis Evaluaciones
        Route::get('mis-evaluaciones', [EvaluacionController::class, 'misEvaluaciones']);
        Route::post('evaluaciones/{id}/responder-objetivos', [EvaluacionController::class, 'responderObjetivos']);

        // ------------------------------------------------------------------
        // Rutas Administrativas Exclusivas (role:admin)
        // ------------------------------------------------------------------
        Route::middleware('role:admin')->group(function () {

            // Gestión de Usuarios
            Route::apiResource('usuarios', UsuarioController::class);
            Route::get('/usuarios/ldap/buscar', [UsuarioController::class, 'buscarLdap']);

            // Escritura de Catálogos
            Route::post('puestos', [PuestoController::class, 'store']);
            Route::put('puestos/{puesto}', [PuestoController::class, 'update']);
            Route::delete('puestos/{puesto}', [PuestoController::class, 'destroy']);
            Route::post('/puestos/importar', [PuestoController::class, 'import']);

            Route::post('clientes', [ClienteController::class, 'store']);
            Route::put('clientes/{cliente}', [ClienteController::class, 'update']);
            Route::delete('clientes/{cliente}', [ClienteController::class, 'destroy']);

            Route::post('paises', [PaisController::class, 'store']);
            Route::put('paises/{pais}', [PaisController::class, 'update']);
            Route::delete('paises/{pais}', [PaisController::class, 'destroy']);

            Route::post('grupos', [GrupoController::class, 'store']);
            Route::put('grupos/{grupo}', [GrupoController::class, 'update']);
            Route::delete('grupos/{grupo}', [GrupoController::class, 'destroy']);
            Route::post('/grupos/importar', [GrupoController::class, 'import']);

            // Evaluaciones Admin
            Route::prefix('evaluaciones')->group(function () {
                Route::post('{id}/aprobar-final', [EvaluacionController::class, 'registrarAprobacionFinal']);

                Route::apiResource('{evaluacion}/objetivos', EvaluacionObjetivoController::class);
                Route::apiResource('{evaluacion}/demostraciones', EvaluacionDemqController::class);
                Route::apiResource('{evaluacion}/mejoras', EvaluacionMejenController::class);
            });

            Route::apiResource('evaluaciones', EvaluacionController::class);
        });
    });
});
