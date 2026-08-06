<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ValorEvaluacion;
use App\Models\Evaluacion;
use App\Http\Requests\StoreValorEvaluacionRequest;
use App\Http\Requests\UpdateValorEvaluacionRequest;
use App\Http\Requests\GuardarAutoevaluacionValoresRequest;
use App\Http\Resources\ValoresEvaluacionResource;
use App\Mail\NotificacionAutoevaluacionLiderMail;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class ValoresEvaluacionController extends Controller
{
    /**
     * Listar todos los valores pertenecientes a una evaluación.
     */
    public function index($evaluacionId): AnonymousResourceCollection
    {
        $valores = ValorEvaluacion::where('ID_EVALUACION', $evaluacionId)->get();
        return ValoresEvaluacionResource::collection($valores);
    }

    /**
     * Crear un valor individual en la evaluación.
     */
    public function store(StoreValorEvaluacionRequest $request, $evaluacionId): JsonResponse
    {
        $data = $request->validated();
        $data['ID_EVALUACION'] = $evaluacionId;

        $valor = ValorEvaluacion::create($data);

        return response()->json([
            'message' => 'Valor registrado exitosamente.',
            'data'    => new ValoresEvaluacionResource($valor)
        ], 201);
    }

    /**
     * Consultar un valor específico.
     */
    public function show($evaluacionId, $id): ValoresEvaluacionResource
    {
        $valor = ValorEvaluacion::where('ID_EVALUACION', $evaluacionId)
            ->where('ID', $id)
            ->firstOrFail();

        return new ValoresEvaluacionResource($valor);
    }

    /**
     * Actualizar un valor individual.
     */
    public function update(UpdateValorEvaluacionRequest $request, $evaluacionId, $id): JsonResponse
    {
        $valor = ValorEvaluacion::where('ID_EVALUACION', $evaluacionId)
            ->where('ID', $id)
            ->firstOrFail();

        $valor->update($request->validated());

        return response()->json([
            'message' => 'Valor actualizado exitosamente.',
            'data'    => new ValoresEvaluacionResource($valor->fresh())
        ], 200);
    }

    /**
     * Eliminar un valor.
     */
    public function destroy($evaluacionId, $id): JsonResponse
    {
        $valor = ValorEvaluacion::where('ID_EVALUACION', $evaluacionId)
            ->where('ID', $id)
            ->firstOrFail();

        $valor->delete();

        return response()->json([
            'message' => 'Registro eliminado correctamente.'
        ], 200);
    }

    /**
     * Guardar/Enviar Autoevaluación: 
     * Actualiza o crea los valores 1 y 2, genera automáticamente el 3 con la fecha actual,
     * cambia el estado de la evaluación a 7 y le notifica por correo electrónico al líder.
     */
    public function guardarAutoevaluacion(GuardarAutoevaluacionValoresRequest $request, $evaluacionId): JsonResponse
    {
        DB::beginTransaction();
        try {
            // Cargamos la evaluación junto con las relaciones 'usuario' y 'lider' requeridas para la notificación
            $evaluacion = Evaluacion::with(['usuario', 'lider'])->findOrFail($evaluacionId);

            $saveValor = function ($idValEva, $valorTexto) use ($evaluacionId) {
                if ($valorTexto !== null) {
                    $item = ValorEvaluacion::where('ID_EVALUACION', $evaluacionId)
                        ->where('ID_VAL_EVA', $idValEva)
                        ->first();

                    if ($item) {
                        $item->update(['VALOR' => $valorTexto]);
                    } else {
                        ValorEvaluacion::create([
                            'ID_EVALUACION' => $evaluacionId,
                            'ID_VAL_EVA'    => $idValEva,
                            'VALOR'         => $valorTexto,
                        ]);
                    }
                }
            };

            // 1. Resumen de Desempeño (ID_VAL_EVA = 1)
            $saveValor(1, $request->resumen_desempeno);

            // 2. Movilidad (ID_VAL_EVA = 2)
            $saveValor(2, (string)$request->movilidad);

            // 3. Fecha y hora automática de la firma/guardado (ID_VAL_EVA = 3)
            $fechaHoraActual = Carbon::now()->toDateTimeString();
            $saveValor(3, $fechaHoraActual);

            // Actualizar estado de la evaluación a 7 (Revisión Final Autoevaluación)
            $evaluacion->ESTADO = 7;
            $evaluacion->FMODIFICACION = now()->format('Y-m-d H:i:s');
            $evaluacion->save();

            DB::commit();

            // 📧 Envío de notificación por correo electrónico al líder
            $correoLider = $evaluacion->lider?->CORREO ?? $evaluacion->lider?->correo;
            $correoEnviado = false;

            if ($correoLider) {
                Mail::to($correoLider)->send(new NotificacionAutoevaluacionLiderMail($evaluacion));
                $correoEnviado = true;
            } else {
                Log::warning("Evaluación ID {$evaluacionId}: El líder no tiene un correo electrónico asignado para notificar el envío de la autoevaluación.");
            }

            return response()->json([
                'success'       => true,
                'message'       => 'Autoevaluación enviada correctamente y se ha notificado al líder vía correo electrónico.',
                'correoEnviado' => $correoEnviado
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error guardando valores de autoevaluación y notificando al líder (ID {$evaluacionId}): " . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Error interno al procesar la autoevaluación.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}
