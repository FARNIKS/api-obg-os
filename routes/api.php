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
use App\Http\Controllers\Api\EvaluacionRespuestaController;
use App\Http\Controllers\Api\EvaluacionObjetivoController;
use App\Http\Controllers\Api\EvaluacionDemqController;
use App\Http\Controllers\Api\EvaluacionMejenController;
use App\Http\Controllers\Api\ValoresEvaluacionController;
use App\Http\Controllers\Api\AdjuntoController;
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

        // --- Perfil y Sesión ---
        Route::get('user', fn(Request $request) => new UsuarioResource($request->user()));
        Route::post('logout', [AuthController::class, 'logout']);

        // ------------------------------------------------------------------
        // Consultas Generales / Catálogos
        // ------------------------------------------------------------------
        Route::get('puestos', [PuestoController::class, 'index']);
        Route::get('puestos/{puesto}', [PuestoController::class, 'show']);

        Route::get('clientes', [ClienteController::class, 'index']);
        Route::get('clientes/{cliente}', [ClienteController::class, 'show']);

        Route::get('paises', [PaisController::class, 'index']);
        Route::get('paises/{pais}', [PaisController::class, 'show']);

        Route::get('grupos', [GrupoController::class, 'index']);
        Route::get('grupos/{grupo}', [GrupoController::class, 'show']);

        Route::get('usuarios/activos', [UsuarioController::class, 'getUsuariosActivos']);

        // ------------------------------------------------------------------
        // Módulo de Adjuntos
        // ------------------------------------------------------------------
        Route::prefix('adjuntos')->group(function () {
            Route::get('registro/{idRegistro}', [AdjuntoController::class, 'getByRegistro'])->whereNumber('idRegistro');
            Route::get('/', [AdjuntoController::class, 'index']);
            Route::post('upload', [AdjuntoController::class, 'upload']);
            Route::post('/', [AdjuntoController::class, 'store']);
            Route::delete('{id}', [AdjuntoController::class, 'destroy'])->whereNumber('id');
        });

        // ------------------------------------------------------------------
        // Evaluaciones - Workflows del Usuario / Colaborador
        // ------------------------------------------------------------------
        Route::prefix('evaluaciones')->group(function () {
            Route::get('mis-evaluaciones', [EvaluacionController::class, 'misEvaluaciones']);
            Route::get('colaborador/{userId}', [EvaluacionController::class, 'getEvaluacionesComoColaborador'])->whereNumber('userId');

            Route::post('{id}/notificar', [EvaluacionRespuestaController::class, 'notificar'])->whereNumber('id');
            Route::post('{id}/notificar-objetivos', [EvaluacionRespuestaController::class, 'enviarNotificacionObjetivos'])->whereNumber('id');
            Route::post('{id}/notificar-rma', [EvaluacionRespuestaController::class, 'notificarRma'])->whereNumber('id');
            Route::post('{id}/procesar-respuesta-web', [EvaluacionRespuestaController::class, 'procesarRespuestaWeb'])->whereNumber('id');
            Route::post('{id}/reenviar-ajustados', [EvaluacionRespuestaController::class, 'reenviarObjetivosAjustados'])->whereNumber('id');
            Route::post('{id}/revision-final-paso0', [EvaluacionRespuestaController::class, 'habilitarRevisionFinalPaso0'])->whereNumber('id');

            // --- Sub-recursos de Evaluación: Valores & Autoevaluación ---
            Route::prefix('{evaluacionId}')->whereNumber('evaluacionId')->group(function () {
                // CRUD independiente de ValoresEvaluacion
                Route::get('valores', [ValoresEvaluacionController::class, 'index']);
                Route::post('valores', [ValoresEvaluacionController::class, 'store']);
                Route::get('valores/{id}', [ValoresEvaluacionController::class, 'show'])->whereNumber('id');
                Route::put('valores/{id}', [ValoresEvaluacionController::class, 'update'])->whereNumber('id');
                Route::delete('valores/{id}', [ValoresEvaluacionController::class, 'destroy'])->whereNumber('id');

                // Envio de la firma/autoevaluación (guarda valores 1, 2 y genera automáticamente el 3, cambia estado a 7)
                Route::post('autoevaluacion', [ValoresEvaluacionController::class, 'guardarAutoevaluacion']);
            });

            // --- ENDPOINTS DE CIERRE Y FINALIZACIÓN (Estado 8) ---
            Route::post('{id}/finalizar-revision-final', [EvaluacionRespuestaController::class, 'finalizarRevisionFinal'])->whereNumber('id');
            Route::post('{id}/aprobar-final', [EvaluacionController::class, 'registrarAprobacionFinal'])->whereNumber('id');
        });

        // ------------------------------------------------------------------
        // Rutas Administrativas Exclusivas (role:admin)
        // ------------------------------------------------------------------
        Route::middleware('role:admin')->group(function () {

            Route::get('usuarios/ldap/buscar', [UsuarioController::class, 'buscarLdap']);
            Route::apiResource('usuarios', UsuarioController::class);

            Route::post('puestos/importar', [PuestoController::class, 'import']);
            Route::post('puestos', [PuestoController::class, 'store']);
            Route::put('puestos/{puesto}', [PuestoController::class, 'update']);
            Route::delete('puestos/{puesto}', [PuestoController::class, 'destroy']);

            Route::post('clientes', [ClienteController::class, 'store']);
            Route::put('clientes/{cliente}', [ClienteController::class, 'update']);
            Route::delete('clientes/{cliente}', [ClienteController::class, 'destroy']);

            Route::post('paises', [PaisController::class, 'store']);
            Route::put('paises/{pais}', [PaisController::class, 'update']);
            Route::delete('paises/{pais}', [PaisController::class, 'destroy']);

            Route::post('grupos/importar', [GrupoController::class, 'import']);
            Route::post('grupos', [GrupoController::class, 'store']);
            Route::put('grupos/{grupo}', [GrupoController::class, 'update']);
            Route::delete('grupos/{grupo}', [GrupoController::class, 'destroy']);

            // CRUD Sub-Recursos Evaluaciones
            Route::apiResource('evaluaciones.objetivos', EvaluacionObjetivoController::class)
                ->parameters(['evaluaciones' => 'evaluacionId', 'objetivos' => 'id'])
                ->whereNumber('evaluacionId')->whereNumber('id');

            Route::apiResource('evaluaciones.demostraciones', EvaluacionDemqController::class)
                ->parameters(['evaluaciones' => 'evaluacionId', 'demostraciones' => 'id'])
                ->whereNumber('evaluacionId')->whereNumber('id');

            Route::apiResource('evaluaciones.mejoras', EvaluacionMejenController::class)
                ->parameters(['evaluaciones' => 'evaluacionId', 'mejoras' => 'id'])
                ->whereNumber('evaluacionId')->whereNumber('id');

            Route::apiResource('evaluaciones', EvaluacionController::class)
                ->whereNumber('evaluacion');
        });
    });
});
