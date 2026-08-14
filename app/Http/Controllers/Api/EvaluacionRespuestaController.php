<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\Evaluacion;
use App\Services\EvaluacionPdfService;
use App\Mail\NotificacionEvaluacionMail;
use App\Mail\RespuestaObjetivosMail;
use App\Mail\NotificacionRmaMail;
use App\Mail\SolicitudAutoevaluacionMail;
use App\Mail\NotificacionRetroalimentacionLiderMail;
use App\Mail\NotificacionTalentoHumanoMail;
use App\Http\Controllers\Api\AdjuntoController;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf; // <-- IMPORTACIÓN AGREGADA

class EvaluacionRespuestaController extends Controller
{
    const TREGISTRO_EVALUACION = 2;

    const ESTADO_ACTIVO                         = 1;
    const ESTADO_PENDIENTE_APROBACION_USUARIO = 2;
    const ESTADO_OBJETIVOS_APROBADOS           = 3;
    const ESTADO_OBJETIVOS_RECHAZADOS          = 4;
    const ESTADO_REVISION_MEDIO_ANO            = 5;
    const ESTADO_REVISION_FINAL_PASO_0        = 6;
    const ESTADO_REVISION_FINAL_AUTOEVALUACION = 7;
    const ESTADO_REVISION_FINAL_COMPLETA      = 8;

    protected EvaluacionPdfService $pdfService;

    public function __construct(EvaluacionPdfService $pdfService)
    {
        $this->pdfService = $pdfService;
    }

    /**
     * Endpoint HTTP para descargar directamente el PDF de una evaluación dada.
     */
    public function descargarPdf($id)
    {
        // 1. Cargar la evaluación con todas las relaciones que necesita el Blade
        $evaluacion = Evaluacion::with([
            'usuario.puesto',
            'usuario.pais',
            'lider.puesto',
            'objetivos',
            'valores',
            'demq',
            'mejen'
        ])->findOrFail($id);

        // 2. Mapear los valores de la tabla de valores
        $valoresMap = $evaluacion->valores ? $evaluacion->valores->pluck('VALOR', 'ID_VAL_EVA') : collect();

        // 3. Formatear y construir exactamente todas las variables declaradas en evaluacion_final.blade.php
        $datosPdf = [
            'nombreUsuario'               => trim("{$evaluacion->usuario?->NOMBRE} {$evaluacion->usuario?->APELLIDO1} {$evaluacion->usuario?->APELLIDO2}"),
            'cargoUsuario'                => $evaluacion->usuario?->puesto?->NOMBRE ?? 'N/A',
            'paisUsuario'                 => $evaluacion->usuario?->pais?->NOMBRE ?? 'N/A',
            'cedulaUsuario'               => $evaluacion->usuario?->CEDULA ?? 'N/A',

            'nombreLider'                 => trim("{$evaluacion->lider?->NOMBRE} {$evaluacion->lider?->APELLIDO1} {$evaluacion->lider?->APELLIDO2}"),
            'cargoLider'                  => $evaluacion->lider?->puesto?->NOMBRE ?? 'N/A',
            'cedulaLider'                 => $evaluacion->lider?->CEDULA ?? 'N/A',

            'anio'                        => $evaluacion->FINICIO ? date('Y', strtotime($evaluacion->FINICIO)) : date('Y'),
            'objetivos'                   => $evaluacion->objetivos ?? [],

            'resumenDesempenoUsuario'     => $valoresMap->get(1) ?? '',
            'movilidad'                   => $valoresMap->get(2) ?? '4',
            'fechaAutoevaluacion'         => $valoresMap->get(3) ?? null,
            'resumenDesempenoLider'       => $valoresMap->get(4) ?? '',
            'resumenValoresLider'         => $valoresMap->get(5) ?? '',
            'calificacion'                => $valoresMap->get(6) ?? 3,
            'fechaAprobacionLider'        => $valoresMap->get(7) ?? null,

            'demostrado'                  => $evaluacion->demq ?? [],
            'mejorar'                     => $evaluacion->mejen ?? [],
        ];

        // 4. Cargar la vista corregida con su conjunto completo de variables
        $pdf = Pdf::loadView('emails.pdf.evaluacion_final', $datosPdf);

        return $pdf->download("Evaluacion_{$id}.pdf");
    }

    public function notificar(Request $request, $id): JsonResponse
    {
        $request->validate([
            'esPrivado'   => 'nullable',
            'adjuntos'    => 'nullable|array',
            'adjuntos.*'  => 'file|max:512000'
        ]);

        try {
            $evaluacion = Evaluacion::with(['usuario', 'lider'])->find($id);

            if (!$evaluacion) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se encontró la evaluación solicitada.'
                ], 404);
            }

            $isPrivado = filter_var($request->input('esPrivado'), FILTER_VALIDATE_BOOLEAN);
            $esPublico = $isPrivado ? 0 : 1;

            $archivosNuevos = $request->file('adjuntos') ?? [];
            $idAutor = Auth::id() ?? $evaluacion->IDLIDER ?? $evaluacion->ID_USUARIO ?? 1;

            $adjuntosNuevos = [];

            if (!empty($archivosNuevos)) {
                $adjuntosNuevos = AdjuntoController::guardarAdjuntosDesdeRequest(
                    $archivosNuevos,
                    $evaluacion->ID,
                    self::TREGISTRO_EVALUACION,
                    $idAutor,
                    $esPublico
                );
            }

            $destinatario = $evaluacion->usuario?->CORREO ?? $evaluacion->usuario?->correo;

            if (!$destinatario) {
                return response()->json([
                    'success' => false,
                    'message' => 'El colaborador no tiene un correo electrónico configurado.'
                ], 422);
            }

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

            $evaluacion->update([
                'ESTADO'        => self::ESTADO_REVISION_MEDIO_ANO,
                'FMODIFICACION' => now()->format('Y-m-d H:i:s')
            ]);

            $destinatario = $evaluacion->usuario?->CORREO ?? $evaluacion->usuario?->correo;

            if (!$destinatario) {
                return response()->json([
                    'success' => true,
                    'message' => 'Se actualizó el estado a Revisión de Medio Año, pero el colaborador no tiene un correo configurado.',
                    'estado'  => self::ESTADO_REVISION_MEDIO_ANO
                ], 200);
            }

            Mail::to($destinatario)->send(new NotificacionRmaMail($evaluacion));

            return response()->json([
                'success' => true,
                'message' => 'Se ha notificado al colaborador y se actualizó el estado de la evaluación a Revisión de Medio Año.',
                'estado'  => self::ESTADO_REVISION_MEDIO_ANO
            ], 200);
        } catch (\Exception $e) {
            Log::error("Error al notificar RMA en evaluación ID {$id}: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Ocurrió un error al procesar la notificación de RMA: ' . $e->getMessage()
            ], 500);
        }
    }

    public function procesarRespuestaWeb(Request $request, $id): JsonResponse
    {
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

            $esAprobado = $request->accion === 'aprobar';
            $nuevoEstado = $esAprobado ? self::ESTADO_OBJETIVOS_APROBADOS : self::ESTADO_OBJETIVOS_RECHAZADOS;

            $evaluacion->update([
                'ESTADO'        => $nuevoEstado,
                'FMODIFICACION' => now()->format('Y-m-d H:i:s')
            ]);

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

    public function habilitarRevisionFinalPaso0(Request $request, $id): JsonResponse
    {
        $request->validate([
            'esPrivado'  => 'nullable',
            'adjuntos'   => 'nullable|array',
            'adjuntos.*' => 'file|max:512000'
        ]);

        try {
            $evaluacion = Evaluacion::with(['usuario', 'lider'])->find($id);

            if (!$evaluacion) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se encontró la evaluación solicitada.'
                ], 404);
            }

            $evaluacion->update([
                'ESTADO'        => self::ESTADO_REVISION_FINAL_PASO_0,
                'FMODIFICACION' => now()->format('Y-m-d H:i:s')
            ]);

            $isPrivado = filter_var($request->input('esPrivado'), FILTER_VALIDATE_BOOLEAN);
            $esPublico = $isPrivado ? 0 : 1;

            $archivosNuevos = $request->file('adjuntos') ?? [];
            $idAutor = Auth::id() ?? $evaluacion->IDLIDER ?? $evaluacion->ID_USUARIO ?? 1;
            $adjuntosCreados = [];

            if (!empty($archivosNuevos)) {
                $adjuntosCreados = AdjuntoController::guardarAdjuntosDesdeRequest(
                    $archivosNuevos,
                    $evaluacion->ID,
                    self::TREGISTRO_EVALUACION,
                    $idAutor,
                    $esPublico
                );
            }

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

    public function notificarRevisionFinal(Request $request, $id): JsonResponse
    {
        $request->validate([
            'esPrivado'  => 'nullable',
            'email_th'   => 'nullable|email',
            'adjuntos'   => 'nullable|array',
            'adjuntos.*' => 'file|max:512000'
        ]);

        try {
            $evaluacion = Evaluacion::with(['usuario.puesto', 'lider'])->find($id);

            if (!$evaluacion) {
                return response()->json([
                    'success' => false,
                    'message' => 'Evaluación no encontrada.'
                ], 404);
            }

            $isPrivado = filter_var($request->input('esPrivado'), FILTER_VALIDATE_BOOLEAN);
            $esPublico = $isPrivado ? 0 : 1;
            $archivosNuevos = $request->file('adjuntos') ?? [];
            $idAutor = Auth::id() ?? $evaluacion->IDLIDER ?? $evaluacion->ID_USUARIO ?? 1;

            // 1. Guardar únicamente los adjuntos que se envían en esta petición
            $adjuntosNuevos = [];
            if (!empty($archivosNuevos)) {
                $adjuntosNuevos = AdjuntoController::guardarAdjuntosDesdeRequest(
                    $archivosNuevos,
                    $evaluacion->ID,
                    self::TREGISTRO_EVALUACION,
                    $idAutor,
                    $esPublico
                );
            }

            // 2. Notificación al Colaborador (solo adjuntos del momento)
            $correoColaborador = $evaluacion->usuario?->CORREO ?? $evaluacion->usuario?->correo;
            $enviadoColaborador = false;

            if ($correoColaborador) {
                Mail::to($correoColaborador)->send(
                    new NotificacionRetroalimentacionLiderMail($evaluacion, $adjuntosNuevos)
                );
                $enviadoColaborador = true;
            } else {
                Log::warning("Evaluación ID {$id}: El colaborador no tiene correo electrónico asignado.");
            }

            // 3. Notificación a Talento Humano (solo adjuntos del momento)
            $correoTH = $request->input('email_th') ?? config('mail.talent_human_email');
            $enviadoTH = false;

            if ($correoTH) {
                Mail::to($correoTH)->send(
                    new NotificacionTalentoHumanoMail($evaluacion, $adjuntosNuevos)
                );
                $enviadoTH = true;
            } else {
                Log::warning("Evaluación ID {$id}: No se configuró ni envió dirección para Talento Humano.");
            }

            return response()->json([
                'success'            => $enviadoColaborador || $enviadoTH,
                'message'            => 'Notificaciones de la revisión final procesadas correctamente.',
                'enviadoColaborador' => $enviadoColaborador,
                'enviadoTH'          => $enviadoTH,
                'adjuntosGuardados'  => count($adjuntosNuevos)
            ], ($enviadoColaborador || $enviadoTH) ? 200 : 422);
        } catch (\Exception $e) {
            Log::error("Error notificando revisión final (Evaluación ID {$id}): " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al procesar la notificación: ' . $e->getMessage()
            ], 500);
        }
    }
}
