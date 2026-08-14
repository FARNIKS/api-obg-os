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

Route::prefix('v1')->group(function () {

    Route::post('login', [AuthController::class, 'login']);
    Route::post('cambiar-contrasena', [AuthController::class, 'cambiarContrasena']);
    Route::post('solicitar-reset-password', [AuthController::class, 'solicitarResetPassword']);
    Route::post('resetear-contrasena', [AuthController::class, 'resetearContrasena']);

    Route::middleware('auth:sanctum')->group(function () {

        Route::get('user', fn(Request $request) => new UsuarioResource($request->user()));
        Route::post('logout', [AuthController::class, 'logout']);

        // ==========================================
        // LECTURA GENERAL (Autenticado)
        // ==========================================
        Route::get('puestos', [PuestoController::class, 'index']);
        Route::get('puestos/{puesto}', [PuestoController::class, 'show'])->whereNumber('puesto');

        Route::get('clientes', [ClienteController::class, 'index']);
        Route::get('clientes/{cliente}', [ClienteController::class, 'show'])->whereNumber('cliente');

        Route::get('paises', [PaisController::class, 'index']);
        Route::get('paises/{pais}', [PaisController::class, 'show'])->whereNumber('pais');

        Route::get('grupos', [GrupoController::class, 'index']);
        Route::get('grupos/{grupo}', [GrupoController::class, 'show'])->whereNumber('grupo');

        Route::get('usuarios/activos', [UsuarioController::class, 'getUsuariosActivos']);
        Route::get('usuarios/lideres', [UsuarioController::class, 'getLideresYAdmins']);
        Route::get('usuarios/ldap/buscar', [UsuarioController::class, 'buscarLdap']);

        // Listar y mostrar usuarios (Solo lectura general)
        Route::get('usuarios', [UsuarioController::class, 'index']);
        Route::get('usuarios/{usuario}', [UsuarioController::class, 'show'])->whereNumber('usuario');


        // ==========================================
        // ESCRITURA Y GESTIÓN (Solo Administradores)
        // ==========================================
        Route::middleware('role:admin')->group(function () {

            // Puestos (Crear, Actualizar, Eliminar, Importar)
            Route::post('puestos/importar', [PuestoController::class, 'import']);
            Route::post('puestos', [PuestoController::class, 'store']);
            Route::put('puestos/{puesto}', [PuestoController::class, 'update'])->whereNumber('puesto');
            Route::delete('puestos/{puesto}', [PuestoController::class, 'destroy'])->whereNumber('puesto');

            // Clientes (Crear, Actualizar, Eliminar)
            Route::post('clientes', [ClienteController::class, 'store']);
            Route::put('clientes/{cliente}', [ClienteController::class, 'update'])->whereNumber('cliente');
            Route::delete('clientes/{cliente}', [ClienteController::class, 'destroy'])->whereNumber('cliente');

            // Países (Crear, Actualizar, Eliminar)
            Route::post('paises', [PaisController::class, 'store']);
            Route::put('paises/{pais}', [PaisController::class, 'update'])->whereNumber('pais');
            Route::delete('paises/{pais}', [PaisController::class, 'destroy'])->whereNumber('pais');

            // Grupos (Crear, Actualizar, Eliminar, Importar)
            Route::post('grupos/importar', [GrupoController::class, 'import']);
            Route::post('grupos', [GrupoController::class, 'store']);
            Route::put('grupos/{grupo}', [GrupoController::class, 'update'])->whereNumber('grupo');
            Route::delete('grupos/{grupo}', [GrupoController::class, 'destroy'])->whereNumber('grupo');

            // Usuarios (Crear, Actualizar, Eliminar / Desactivar)
            Route::post('usuarios', [UsuarioController::class, 'store']);
            Route::put('usuarios/{usuario}', [UsuarioController::class, 'update'])->whereNumber('usuario');
            Route::delete('usuarios/{usuario}', [UsuarioController::class, 'destroy'])->whereNumber('usuario');
        });


        // ==========================================
        // ADJUNTOS
        // ==========================================
        Route::prefix('adjuntos')->group(function () {
            Route::get('registro/{idRegistro}', [AdjuntoController::class, 'getByRegistro'])->whereNumber('idRegistro');
            Route::get('/', [AdjuntoController::class, 'index']);
            Route::post('upload', [AdjuntoController::class, 'upload']);
            Route::post('/', [AdjuntoController::class, 'store']);
            Route::delete('{id}', [AdjuntoController::class, 'destroy'])->whereNumber('id');
        });


        // ==========================================
        // EVALUACIONES Y MÓDULOS ASOCIADOS
        // ==========================================
        Route::prefix('evaluaciones')->group(function () {
            Route::get('mis-evaluaciones', [EvaluacionController::class, 'misEvaluaciones']);
            Route::get('colaborador/{userId}', [EvaluacionController::class, 'getEvaluacionesComoColaborador'])->whereNumber('userId');

            Route::post('{id}/notificar', [EvaluacionRespuestaController::class, 'notificar'])->whereNumber('id');
            Route::post('{id}/notificar-objetivos', [EvaluacionRespuestaController::class, 'enviarNotificacionObjetivos'])->whereNumber('id');
            Route::post('{id}/guardar-estatus-objetivos', [EvaluacionObjetivoController::class, 'guardarEstatus'])->whereNumber('id');
            Route::post('{id}/procesar-respuesta-web', [EvaluacionRespuestaController::class, 'procesarRespuestaWeb'])->whereNumber('id');
            Route::post('{id}/reenviar-ajustados', [EvaluacionRespuestaController::class, 'reenviarObjetivosAjustados'])->whereNumber('id');

            Route::post('{id}/notificar-rma', [EvaluacionRespuestaController::class, 'notificarRma'])->whereNumber('id');
            Route::post('{id}/revision-final-paso0', [EvaluacionRespuestaController::class, 'habilitarRevisionFinalPaso0'])->whereNumber('id');
            Route::post('{id}/notificar-revision-final', [EvaluacionRespuestaController::class, 'notificarRevisionFinal'])->whereNumber('id');

            Route::get('{id}/descargar-pdf', [EvaluacionRespuestaController::class, 'descargarPdf'])->whereNumber('id');

            Route::prefix('{evaluacionId}')->whereNumber('evaluacionId')->group(function () {
                Route::get('detalle-completo', [ValoresEvaluacionController::class, 'obtenerDetalleCompleto']);
                Route::get('valores', [ValoresEvaluacionController::class, 'index']);
                Route::post('valores', [ValoresEvaluacionController::class, 'store']);
                Route::get('valores/{id}', [ValoresEvaluacionController::class, 'show'])->whereNumber('id');
                Route::put('valores/{id}', [ValoresEvaluacionController::class, 'update'])->whereNumber('id');
                Route::delete('valores/{id}', [ValoresEvaluacionController::class, 'destroy'])->whereNumber('id');

                Route::post('autoevaluacion', [ValoresEvaluacionController::class, 'guardarAutoevaluacion']);
                Route::post('retroalimentacion-lider', [ValoresEvaluacionController::class, 'guardarRetroalimentacionLider']);
            });

            Route::post('{id}/finalizar-revision-final', [EvaluacionRespuestaController::class, 'finalizarRevisionFinal'])->whereNumber('id');
            Route::post('{id}/aprobar-final', [EvaluacionController::class, 'registrarAprobacionFinal'])->whereNumber('id');
        });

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
