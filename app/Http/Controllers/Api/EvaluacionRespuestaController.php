<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\Evaluacion;
use App\Models\Adjunto;
use App\Mail\NotificacionEvaluacionMail;
use App\Mail\RespuestaObjetivosMail; // Mailable para notificar al líder
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class EvaluacionRespuestaController extends Controller
{
    const TREGISTRO_EVALUACION = 2;

    /**
     * Notifica por correo al Colaborador y adjunta los archivos vinculados en la tabla ADJUNTOS (Fase 1)
     */
    public function notificar($id): JsonResponse
    {
        try {
            $evaluacion = Evaluacion::with(['usuario', 'lider'])->find($id);

            if (!$evaluacion) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se encontró la evaluación solicitada.'
                ], 404);
            }

            // Consultar adjuntos guardados previamente para esta evaluación
            $adjuntos = Adjunto::where('IDREGISTRO', $evaluacion->ID)
                ->where('TREGISTRO', self::TREGISTRO_EVALUACION)
                ->get();

            // Correo del destinatario (Colaborador)
            $destinatario = $evaluacion->usuario?->CORREO ?? $evaluacion->usuario?->correo;

            if (!$destinatario) {
                return response()->json([
                    'success' => false,
                    'message' => 'El colaborador no tiene un correo electrónico configurado.'
                ], 422);
            }

            // Enviar correo adjuntando los archivos físicos
            Mail::to($destinatario)->send(new NotificacionEvaluacionMail($evaluacion, $adjuntos));

            return response()->json([
                'success' => true,
                'message' => 'Notificación enviada correctamente con los archivos adjuntos.'
            ], 200);
        } catch (\Exception $e) {
            Log::error('Error al enviar correo de evaluación: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Ocurrió un error al procesar el correo: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Alias / Método específico para notificar objetivos de la evaluación al colaborador
     */
    public function enviarNotificacionObjetivos($id): JsonResponse
    {
        return $this->notificar($id);
    }

    /**
     * Procesar respuesta web (aprobación/rechazo) de objetivos desde React (Fase 2)
     * Cambia el estado de la evaluación y notifica condicionalmente al LÍDER.
     */
    public function procesarRespuestaWeb(Request $request, $id): JsonResponse
    {
        // 1. Validar parámetros de entrada
        $request->validate([
            'accion'      => 'required|in:aprobar,rechazar',
            'comentarios' => 'required_if:accion,rechazar|nullable|string'
        ], [
            'accion.required'         => 'Debe especificar si desea aprobar o rechazar.',
            'comentarios.required_if' => 'El motivo del rechazo es obligatorio para notificar a su líder.'
        ]);

        try {
            $evaluacion = Evaluacion::with(['usuario', 'lider'])->find($id);

            if (!$evaluacion) {
                return response()->json([
                    'success' => false,
                    'message' => 'Evaluación no encontrada.'
                ], 404);
            }

            // 2. Definir nuevo estado en BD según la acción elegida
            // (Ajustar los IDs numéricos de estado según tu tabla ESTADOS: ej. 3 = Aprobado/Activo, 4 = Rechazado/En Ajuste)
            $esAprobado = $request->accion === 'aprobar';
            $nuevoEstado = $esAprobado ? 3 : 4;

            $evaluacion->update([
                'ESTADO'        => $nuevoEstado,
                'FMODIFICACION' => now()->format('Y-m-d H:i:s')
            ]);

            // 3. Obtener correo del LÍDER
            $correoLider = $evaluacion->lider?->CORREO ?? $evaluacion->lider?->correo;
            $correoEnviado = false;

            if ($correoLider) {
                // Se envía el Mailable correspondiente a la decisión pasándole la acción y el motivo
                Mail::to($correoLider)->send(
                    new RespuestaObjetivosMail($evaluacion, $request->accion, $request->comentarios)
                );
                $correoEnviado = true;
            } else {
                Log::warning("No se pudo notificar al líder en la evaluación ID {$evaluacion->ID}: El líder no tiene correo asignado.");
            }

            return response()->json([
                'success' => true,
                'message' => $esAprobado
                    ? 'Has aceptado los objetivos correctamente. Se ha notificado a tu líder.'
                    : 'Se han enviado tus observaciones de rechazo al líder correctamente.',
                'estado'  => $nuevoEstado,
                'correoEnviado' => $correoEnviado
            ], 200);
        } catch (\Exception $e) {
            Log::error("Error procesando respuesta web en evaluación ID {$id}: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Ocurrió un error interno al procesar la respuesta: ' . $e->getMessage()
            ], 500);
        }
    }
}
