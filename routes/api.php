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
        // Consultas Generales / Catálogos (Lectura)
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
        // Módulo de Adjuntos (Optimizado para React)
        // ------------------------------------------------------------------
        Route::prefix('adjuntos')->group(function () {
            // Consulta de adjuntos con soporte de query params: ?tRegistro=2&esPublico=1
            Route::get('registro/{idRegistro}', [AdjuntoController::class, 'getByRegistro'])->whereNumber('idRegistro');
            Route::get('/', [AdjuntoController::class, 'index']);

            // Subida de archivos (individual o lote)
            Route::post('upload', [AdjuntoController::class, 'upload']);
            Route::post('/', [AdjuntoController::class, 'store']);

            // Eliminación física y lógica por ID
            Route::delete('{id}', [AdjuntoController::class, 'destroy'])->whereNumber('id');
        });

        // ------------------------------------------------------------------
        // Evaluaciones - Consultas y Workflows del Usuario / Colaborador
        // ------------------------------------------------------------------
        Route::prefix('evaluaciones')->group(function () {
            // Endpoints estáticos de consulta
            Route::get('mis-evaluaciones', [EvaluacionController::class, 'misEvaluaciones']);
            Route::get('colaborador/{userId}', [EvaluacionController::class, 'getEvaluacionesComoColaborador'])->whereNumber('userId');

            // Workflows, Acciones y Respuestas (Fases 1, 2, RMA y Paso 0)
            Route::post('{id}/notificar', [EvaluacionRespuestaController::class, 'notificar'])->whereNumber('id');
            Route::post('{id}/notificar-objetivos', [EvaluacionRespuestaController::class, 'enviarNotificacionObjetivos'])->whereNumber('id');
            Route::post('{id}/notificar-rma', [EvaluacionRespuestaController::class, 'notificarRma'])->whereNumber('id');
            Route::post('{id}/procesar-respuesta-web', [EvaluacionRespuestaController::class, 'procesarRespuestaWeb'])->whereNumber('id');
            Route::post('{id}/reenviar-ajustados', [EvaluacionRespuestaController::class, 'reenviarObjetivosAjustados'])->whereNumber('id');
            Route::post('{id}/revision-final-paso0', [EvaluacionRespuestaController::class, 'habilitarRevisionFinalPaso0'])->whereNumber('id');
            Route::post('{id}/aprobar-final', [EvaluacionController::class, 'registrarAprobacionFinal'])->whereNumber('id');
        });

        // ------------------------------------------------------------------
        // Rutas Administrativas Exclusivas (role:admin)
        // ------------------------------------------------------------------
        Route::middleware('role:admin')->group(function () {

            // Gestión de Usuarios e Integración LDAP
            Route::get('usuarios/ldap/buscar', [UsuarioController::class, 'buscarLdap']);
            Route::apiResource('usuarios', UsuarioController::class);

            // Escritura e Importación de Catálogos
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

            // --------------------------------------------------------------
            // Evaluaciones & Sub-Recursos (CRUD Admin)
            // --------------------------------------------------------------

            // Sub-recursos anidados para CRUD de Objetivos, Demostraciones y Mejoras
            Route::apiResource('evaluaciones.objetivos', EvaluacionObjetivoController::class)
                ->parameters([
                    'evaluaciones' => 'evaluacionId',
                    'objetivos'    => 'id'
                ])->whereNumber('evaluacionId')->whereNumber('id');

            Route::apiResource('evaluaciones.demostraciones', EvaluacionDemqController::class)
                ->parameters([
                    'evaluaciones'   => 'evaluacionId',
                    'demostraciones' => 'id'
                ])->whereNumber('evaluacionId')->whereNumber('id');

            Route::apiResource('evaluaciones.mejoras', EvaluacionMejenController::class)
                ->parameters([
                    'evaluaciones' => 'evaluacionId',
                    'mejoras'      => 'id'
                ])->whereNumber('evaluacionId')->whereNumber('id');

            // Recurso principal Evaluaciones (CRUD completo)
            Route::apiResource('evaluaciones', EvaluacionController::class)
                ->whereNumber('evaluacion');
        });
    });
});
