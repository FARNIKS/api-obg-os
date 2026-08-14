<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ValorEvaluacion;
use App\Models\Evaluacion;
use App\Http\Requests\StoreValorEvaluacionRequest;
use App\Http\Requests\UpdateValorEvaluacionRequest;
use App\Http\Requests\GuardarAutoevaluacionValoresRequest;
use App\Http\Requests\GuardarRetroalimentacionLiderRequest;
use App\Http\Resources\ValoresEvaluacionResource;
use App\Http\Resources\EvaluacionDetalleResource;
use App\Mail\NotificacionAutoevaluacionLiderMail;
use App\Mail\NotificacionRetroalimentacionLiderMail;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class ValoresEvaluacionController extends Controller
{
    public function index($evaluacionId): AnonymousResourceCollection
    {
        $valores = ValorEvaluacion::where('ID_EVALUACION', $evaluacionId)->get();
        return ValoresEvaluacionResource::collection($valores);
    }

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

    public function show($evaluacionId, $id): ValoresEvaluacionResource
    {
        $valor = ValorEvaluacion::where('ID_EVALUACION', $evaluacionId)
            ->where('ID', $id)
            ->firstOrFail();

        return new ValoresEvaluacionResource($valor);
    }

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

    public function guardarAutoevaluacion(GuardarAutoevaluacionValoresRequest $request, $evaluacionId): JsonResponse
    {
        DB::beginTransaction();
        try {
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

            $saveValor(1, $request->resumen_desempeno);
            $saveValor(2, (string)$request->movilidad);

            $fechaHoraActual = Carbon::now()->toDateTimeString();
            $saveValor(3, $fechaHoraActual);

            $evaluacion->ESTADO = 7;
            $evaluacion->FMODIFICACION = now()->format('Y-m-d H:i:s');
            $evaluacion->save();

            DB::commit();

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
    public function guardarRetroalimentacionLider(GuardarRetroalimentacionLiderRequest $request, $evaluacionId): JsonResponse
    {
        DB::beginTransaction();
        try {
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

            $saveValor(4, $request->resumen_desempeno_lider);
            $saveValor(5, $request->resumen_valores_lider);
            $saveValor(6, (string)$request->calificacion);

            $fechaAprobacionLider = Carbon::now()->toDateTimeString();
            $saveValor(7, $fechaAprobacionLider);

            // Actualizamos estado a Revisión Final Completa (Estado 8)
            $evaluacion->ESTADO = 8;
            $evaluacion->FMODIFICACION = now()->format('Y-m-d H:i:s');
            $evaluacion->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Retroalimentación y estado de evaluación guardados correctamente.',
                'data'    => [
                    'fecha_aprobacion_lider' => $fechaAprobacionLider
                ]
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error guardando la retroalimentación del líder (ID {$evaluacionId}): " . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Error interno al procesar la retroalimentación del líder.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
    public function obtenerDetalleCompleto($evaluacionId)
    {
        $evaluacion = Evaluacion::with([
            'usuario.puesto',
            'usuario.pais',
            'lider.puesto',
            'objetivos',
            'valores', // <-- Cambiar 'valoresEvaluacion' por 'valores'
            'demq',
            'mejen'
        ])->findOrFail($evaluacionId);

        return response()->json([
            'status' => 'success',
            'data'   => new EvaluacionDetalleResource($evaluacion)
        ], 200);
    }
}
