<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UsuarioController;
use App\Http\Controllers\Api\PaisController;
use App\Http\Controllers\Api\GrupoController;
use App\Http\Controllers\Api\ClienteController;
use App\Http\Controllers\Api\PuestoController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::apiResource('puestos', PuestoController::class);
Route::apiResource('clientes', ClienteController::class);
Route::apiResource('usuarios', UsuarioController::class);
Route::apiResource('paises', PaisController::class);
Route::apiResource('grupos', GrupoController::class);
