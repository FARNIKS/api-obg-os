<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UsuarioController;
use App\Http\Controllers\Api\PaisController;
use App\Http\Controllers\Api\GrupoController;
use App\Http\Controllers\Api\ClienteController;
use App\Http\Controllers\Api\PuestoController;
use App\Http\Controllers\Api\EvaluacionController;
use App\Http\Controllers\Api\EvaluacionObjetivoController;
use App\Http\Controllers\Api\EvaluacionDemqController;
use App\Http\Controllers\Api\EvaluacionMejenController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// --------------------------------------------------------------------------
// Módulos Generales / Catálogos
// --------------------------------------------------------------------------
Route::apiResource('usuarios', UsuarioController::class);
Route::apiResource('puestos', PuestoController::class);
Route::apiResource('clientes', ClienteController::class);
Route::apiResource('paises', PaisController::class);
Route::apiResource('grupos', GrupoController::class);

// --------------------------------------------------------------------------
// Módulo de Evaluaciones
// --------------------------------------------------------------------------

// 1. Ruta dedicada para "Mis Evaluaciones" (Usuario autenticado)
Route::get('mis-evaluaciones', [EvaluacionController::class, 'misEvaluaciones'])
    ->middleware('auth:sanctum')
    ->name('evaluaciones.mis-evaluaciones');

// 2. Acciones específicas y Sub-recursos anidados de Evaluaciones
Route::prefix('evaluaciones')->name('evaluaciones.')->group(function () {

    // Acciones de Negocio / Flujo de Evaluaciones
    Route::post('{id}/responder-objetivos', [EvaluacionController::class, 'responderObjetivos'])->name('responder-objetivos');
    Route::post('{id}/aprobar-final', [EvaluacionController::class, 'registrarAprobacionFinal'])->name('aprobar-final');

    // Sub-recursos anidados (Objetivos, DEMQ, MEJEN)
    Route::apiResource('{evaluacion}/objetivos', EvaluacionObjetivoController::class);
    Route::apiResource('{evaluacion}/demostraciones', EvaluacionDemqController::class);
    Route::apiResource('{evaluacion}/mejoras', EvaluacionMejenController::class);
});

// 3. Recurso principal de Evaluaciones (CRUD Completo / Vista Admin)
Route::apiResource('evaluaciones', EvaluacionController::class);
