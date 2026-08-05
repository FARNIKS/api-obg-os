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

        Route::get('usuarios/activos', [UsuarioController::class, 'getUsuariosActivos']);

        // ------------------------------------------------------------------
        // Gestión de Adjuntos (Subida, Consulta por Registro y Eliminación)
        // ------------------------------------------------------------------
        Route::post('adjuntos', [AdjuntoController::class, 'upload']);
        Route::get('adjuntos/registro/{idRegistro}', [AdjuntoController::class, 'getByRegistro']);
        Route::delete('adjuntos/{id}', [AdjuntoController::class, 'destroy']);

        // ------------------------------------------------------------------
        // Mis Evaluaciones (Rutas Estáticas de Consulta)
        // ------------------------------------------------------------------
        Route::get('/evaluaciones/mis-evaluaciones', [EvaluacionController::class, 'misEvaluaciones']);
        Route::get('evaluaciones/colaborador/{userId}', [EvaluacionController::class, 'getEvaluacionesComoColaborador']);    // Workflows de Notificaciones (Fase 1 y Fase 2)
        Route::post('evaluaciones/{id}/notificar', [EvaluacionRespuestaController::class, 'notificar'])->whereNumber('id');
        Route::post('evaluaciones/{id}/notificar-objetivos', [EvaluacionRespuestaController::class, 'enviarNotificacionObjetivos'])->whereNumber('id');
        Route::post('evaluaciones/{id}/procesar-respuesta-web', [EvaluacionRespuestaController::class, 'procesarRespuestaWeb'])->whereNumber('id');
        Route::post('evaluaciones/{id}/reenviar-ajustados', [EvaluacionRespuestaController::class, 'reenviarObjetivosAjustados'])->whereNumber('id');

        // ------------------------------------------------------------------
        // Rutas Administrativas Exclusivas (role:admin)
        // ------------------------------------------------------------------
        Route::middleware('role:admin')->group(function () {

            // Gestión de Usuarios
            Route::apiResource('usuarios', UsuarioController::class);
            Route::get('usuarios/ldap/buscar', [UsuarioController::class, 'buscarLdap']);

            // Escritura e Importación de Catálogos
            Route::post('puestos', [PuestoController::class, 'store']);
            Route::put('puestos/{puesto}', [PuestoController::class, 'update']);
            Route::delete('puestos/{puesto}', [PuestoController::class, 'destroy']);
            Route::post('puestos/importar', [PuestoController::class, 'import']);

            Route::post('clientes', [ClienteController::class, 'store']);
            Route::put('clientes/{cliente}', [ClienteController::class, 'update']);
            Route::delete('clientes/{cliente}', [ClienteController::class, 'destroy']);

            Route::post('paises', [PaisController::class, 'store']);
            Route::put('paises/{pais}', [PaisController::class, 'update']);
            Route::delete('paises/{pais}', [PaisController::class, 'destroy']);

            Route::post('grupos', [GrupoController::class, 'store']);
            Route::put('grupos/{grupo}', [GrupoController::class, 'update']);
            Route::delete('grupos/{grupo}', [GrupoController::class, 'destroy']);
            Route::post('grupos/importar', [GrupoController::class, 'import']);

            // --------------------------------------------------------------
            // Evaluaciones & Sub-Recursos (Admin / Creación / Edición)
            // --------------------------------------------------------------
            Route::post('evaluaciones/{id}/aprobar-final', [EvaluacionController::class, 'registrarAprobacionFinal'])->whereNumber('id');
            Route::post('/evaluaciones/{id}/notificar-rma', [EvaluacionRespuestaController::class, 'notificarRma']);


            // Sub-recursos anidados con mapeo explícito de variables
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

            // Recurso principal Evaluaciones (Protegido para admitir solo IDs numéricos)
            Route::apiResource('evaluaciones', EvaluacionController::class)
                ->whereNumber('evaluacion');
        });
    });
});
