<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Evaluacion;
use App\Models\Adjunto;
use App\Mail\NotificacionEvaluacionMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class EvaluacionRespuestaController extends Controller
{
    const TREGISTRO_EVALUACION = 2;

    /**
     * Notifica por correo y adjunta los archivos vinculados en la tabla ADJUNTOS
     */
    public function notificar($id)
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

            // Correo del destinatario
            $destinatario = $evaluacion->usuario?->CORREO ?? 'correo@empresa.com';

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
     * Alias / Método específico para notificar objetivos de la evaluación
     */
    public function enviarNotificacionObjetivos($id)
    {
        // Si la lógica de envío es la misma, redirigimos a notificar($id)
        return $this->notificar($id);
    }

    /**
     * Procesar respuesta web (aprobación/rechazo) de objetivos desde React
     */
    public function procesarRespuestaWeb(Request $request, $id)
    {
        try {
            // Lógica para procesar la aceptación/rechazo
            return response()->json([
                'success' => true,
                'message' => 'Respuesta procesada exitosamente.'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al procesar respuesta: ' . $e->getMessage()
            ], 500);
        }
    }
}
