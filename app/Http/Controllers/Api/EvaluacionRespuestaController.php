<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\Evaluacion;
use App\Models\Adjunto;
use App\Mail\NotificacionEvaluacionMail;
use App\Mail\RespuestaObjetivosMail;
use App\Mail\NotificacionRmaMail;
use App\Mail\SolicitudAutoevaluacionMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class EvaluacionRespuestaController extends Controller
{
    const TREGISTRO_EVALUACION = 2;

    // Define el ID numérico del estado "Revisión de Medio Año" en tu base de datos
    const ESTADO_REVISION_MEDIO_ANO = 5;
    const ESTADO_REVISION_FINAL_PASO_0 = 6;

    /**
     * Notifica por correo al Colaborador y procesa/adjunta los archivos vinculados en la tabla ADJUNTOS (Fase 1)
     */
    /**
     * Notifica por correo al Colaborador enviando ÚNICAMENTE los archivos 
     * adjuntos que se acaban de subir en esta solicitud.
     */
    public function notificar(Request $request, $id): JsonResponse
    {
        // 1. Validación de parámetros y archivos entrantes
        $request->validate([
            'esPrivado'  => 'nullable',
            'adjuntos'   => 'nullable|array',
            'adjuntos.*' => 'file|max:512000' // 500 MB máximo por archivo
        ]);

        try {
            $evaluacion = Evaluacion::with(['usuario', 'lider'])->find($id);

            if (!$evaluacion) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se encontró la evaluación solicitada.'
                ], 404);
            }

            // 2. Determinar visibilidad de los adjuntos entrantes
            $isPrivado = filter_var($request->input('esPrivado'), FILTER_VALIDATE_BOOLEAN);
            $esPublico = $isPrivado ? 0 : 1;

            $archivosNuevos = $request->file('adjuntos') ?? [];
            $idAutor = Auth::id() ?? $evaluacion->IDLIDER ?? $evaluacion->ID_USUARIO ?? 1;

            $adjuntosNuevos = [];

            // 3. Si se enviaron archivos en ESTA solicitud, procesarlos y guardarlos en BD/Disco
            if (!empty($archivosNuevos)) {
                $adjuntosNuevos = AdjuntoController::guardarAdjuntosDesdeRequest(
                    $archivosNuevos,
                    $evaluacion->ID,
                    self::TREGISTRO_EVALUACION,
                    $idAutor,
                    $esPublico
                );
            }

            // 4. Obtener correo del colaborador
            $destinatario = $evaluacion->usuario?->CORREO ?? $evaluacion->usuario?->correo;

            if (!$destinatario) {
                return response()->json([
                    'success' => false,
                    'message' => 'El colaborador no tiene un correo electrónico configurado.'
                ], 422);
            }

            // 5. Enviar el correo enviando ÚNICAMENTE el array $adjuntosNuevos (si está vacío, el correo va sin adjuntos)
            Mail::to($destinatario)->send(new NotificacionEvaluacionMail($evaluacion, $adjuntosNuevos));

            return response()->json([
                'success'       => true,
                'message'       => !empty($adjuntosNuevos)
                    ? 'Notificación enviada correctamente con los nuevos archivos adjuntos.'
                    : 'Notificación enviada correctamente (sin archivos adjuntos).',
                'correoEnviado' => true
            ], 200);
        } catch (\Exception $e) {
            Log::error("Error al enviar correo de evaluación ID {$id}: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Ocurrió un error al procesar el correo: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Alias / Método específico para notificar objetivos de la evaluación al colaborador
     */
    public function enviarNotificacionObjetivos(Request $request, $id): JsonResponse
    {
        return $this->notificar($request, $id);
    }

    public function notificarRma($id): JsonResponse
    {
        try {
            $evaluacion = Evaluacion::with(['usuario', 'lider'])->find($id);

            if (!$evaluacion) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se encontró la evaluación solicitada.'
                ], 404);
            }

            // 1. Cambiar el estado de la Evaluación en BD a "Revisión de Medio Año"
            $evaluacion->update([
                'ESTADO'        => self::ESTADO_REVISION_MEDIO_ANO,
                'FMODIFICACION' => now()->format('Y-m-d H:i:s')
            ]);

            // 2. Obtener correo del colaborador
            $destinatario = $evaluacion->usuario?->CORREO ?? $evaluacion->usuario?->correo;

            if (!$destinatario) {
                return response()->json([
                    'success' => true,
                    'message' => 'Se actualizó el estado a Revisión de Medio Año, pero el colaborador no tiene un correo configurado.'
                ], 200);
            }

            // 3. Enviar correo al colaborador
            Mail::to($destinatario)->send(new NotificacionRmaMail($evaluacion));

            return response()->json([
                'success' => true,
                'message' => 'Se ha notificado al colaborador y se actualizó el estado de la evaluación a Revisión de Medio Año.'
            ], 200);
        } catch (\Exception $e) {
            Log::error("Error al notificar RMA en evaluación ID {$id}: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Ocurrió un error al procesar la notificación de RMA: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Procesar respuesta web (aprobación/rechazo) de objetivos desde React (Fase 2)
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

    /**
     * Habilita la Revisión Final (Paso 0), actualiza observaciones de objetivos,
     * almacena adjuntos en el servidor empresarial y notifica al colaborador.
     */
    public function habilitarRevisionFinalPaso0(Request $request, $id): JsonResponse
    {
        // Validación directa (500 MB por archivo individual)
        $request->validate([
            'objetivos'              => 'nullable|array',
            'objetivos.*.id'         => 'required_with:objetivos|integer',
            'objetivos.*.estatus'    => 'nullable|string',
            'objetivos.*.comentario' => 'nullable|string',
            'esPrivado'              => 'nullable',
            'adjuntos'               => 'nullable|array',
            'adjuntos.*'             => 'file|max:512000'
        ]);

        try {
            $evaluacion = Evaluacion::with(['usuario', 'lider', 'objetivos'])->find($id);

            if (!$evaluacion) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se encontró la evaluación solicitada.'
                ], 404);
            }

            // 1. Actualizar rectificaciones de objetivos si aplican
            if ($request->filled('objetivos') && is_array($request->objetivos)) {
                foreach ($request->objetivos as $objData) {
                    $objetivo = $evaluacion->objetivos()->where('ID', $objData['id'])->first();
                    if ($objetivo) {
                        $estatus = $objData['estatus'] ?? '';
                        $comentario = $objData['comentario'] ?? '';
                        $comentarioConcatenado = trim("{$estatus} - {$comentario}");

                        $objetivo->update([
                            'OBSERVACIONES' => $comentarioConcatenado,
                            'FMODIFICACION' => now()->format('Y-m-d H:i:s')
                        ]);
                    }
                }
            }

            // 2. Cambiar estado a 6 (Revision Final - Paso 0 Activado)
            $evaluacion->update([
                'ESTADO'        => self::ESTADO_REVISION_FINAL_PASO_0,
                'FMODIFICACION' => now()->format('Y-m-d H:i:s')
            ]);

            // 3. Determinar visibilidad de los adjuntos
            $isPrivado = filter_var($request->input('esPrivado'), FILTER_VALIDATE_BOOLEAN);
            $esPublico = $isPrivado ? 0 : 1;

            $archivosNuevos = $request->file('adjuntos') ?? [];
            $idAutor = Auth::id() ?? $evaluacion->IDLIDER ?? $evaluacion->ID_USUARIO ?? 1;
            $adjuntosCreados = [];

            // 4. Delegar la persistencia física al Helper de AdjuntoController
            if (!empty($archivosNuevos)) {
                $adjuntosCreados = \App\Http\Controllers\Api\AdjuntoController::guardarAdjuntosDesdeRequest(
                    $archivosNuevos,
                    $evaluacion->ID,
                    self::TREGISTRO_EVALUACION,
                    $idAutor,
                    $esPublico
                );
            }

            // 5. Notificar al colaborador
            $destinatario = $evaluacion->usuario?->CORREO ?? $evaluacion->usuario?->correo;
            $correoEnviado = false;

            if ($destinatario) {
                Mail::to($destinatario)->send(new SolicitudAutoevaluacionMail($evaluacion, $adjuntosCreados, $isPrivado));
                $correoEnviado = true;
            } else {
                Log::warning("Evaluación ID {$id}: El colaborador no tiene correo asignado.");
            }

            return response()->json([
                'success'       => true,
                'message'       => 'Se ha habilitado la Revisión Final (Paso 0) y se ha notificado al colaborador.',
                'estado'        => self::ESTADO_REVISION_FINAL_PASO_0,
                'correoEnviado' => $correoEnviado
            ], 200);
        } catch (\Exception $e) {
            Log::error("Error al habilitar Paso 0 en evaluación ID {$id}: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Ocurrió un error interno al activar el Paso 0: ' . $e->getMessage()
            ], 500);
        }
    }
}
