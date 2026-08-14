<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEvaluacionRequest;
use App\Http\Requests\UpdateEvaluacionRequest;
use App\Http\Resources\EvaluacionResource;
use App\Mail\NotificacionEvaluacionMail;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\RevisionFinalEvaluacionMail;
use Illuminate\Support\Facades\Storage;
use App\Models\Evaluacion;
use Illuminate\Http\Request;

class EvaluacionController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $evaluaciones = Evaluacion::with([
            'usuario',
            'lider',
            'autor',
            'estadoModel',
            'objetivos',
            'demq',
            'mejen'
        ])->get();

        return EvaluacionResource::collection($evaluaciones);
    }


    public function getEvaluacionesComoColaborador($userId)
    {
        $evaluaciones = Evaluacion::with([
            'usuario.puesto',
            'usuario.pais',
            'lider.puesto',
            'lider.pais',
            'autor',
            'estadoModel',
            'objetivos',
            'valores',
            'demq',
            'mejen'
        ])
            ->where('ID_USUARIO', $userId)
            ->where('ID_LIDER', '!=', $userId)
            ->get();

        // Devuelve el array formateado estándar del Resource
        return EvaluacionResource::collection($evaluaciones);
    }

    public function misEvaluaciones(Request $request)
    {
        $usuario = $request->user();
        $usuarioId = (int) ($usuario->ID ?? $usuario->id ?? $usuario->getKey());

        $evaluaciones = Evaluacion::with([
            'usuario.puesto', // Cargar relaciones anidadas
            'usuario.pais',
            'lider.puesto',
            'lider.pais',
            'autor',
            'estadoModel',
            'objetivos',
            'valores',
            'demq',
            'mejen'
        ])
            ->where('ID_LIDER', $usuarioId)
            ->get();

        return EvaluacionResource::collection($evaluaciones);
    }

    public function store(StoreEvaluacionRequest $request): JsonResponse
    {
        $evaluacion = Evaluacion::create($request->validated());
        return response()->json(new EvaluacionResource($evaluacion->load(['usuario', 'lider'])), 201);
    }

    public function show($id): JsonResponse
    {
        $evaluacion = Evaluacion::with(['usuario', 'lider', 'objetivos', 'demq', 'mejen'])->find($id);

        if (!$evaluacion) {
            return response()->json(['message' => 'Evaluación no encontrada'], 404);
        }

        return response()->json(new EvaluacionResource($evaluacion), 200);
    }

    public function update(UpdateEvaluacionRequest $request, $id): JsonResponse
    {
        $evaluacion = Evaluacion::find($id);

        if (!$evaluacion) {
            return response()->json(['message' => 'Evaluación no encontrada'], 404);
        }

        $evaluacion->update($request->validated());

        return response()->json(new EvaluacionResource($evaluacion->load(['usuario', 'lider'])), 200);
    }

    public function destroy($id): JsonResponse
    {
        $evaluacion = Evaluacion::find($id);

        if (!$evaluacion) {
            return response()->json(['message' => 'Evaluación no encontrada'], 404);
        }

        // Eliminación lógica: solo cambiamos el estado a 0
        $evaluacion->update(['ESTADO' => 0]);

        return response()->json([
            'message' => 'Evaluación eliminada correctamente',
            'data'    => new EvaluacionResource($evaluacion)
        ], 200);
    }

    public function responderObjetivos(Request $request, $id): JsonResponse
    {
        $request->validate([
            'accion'      => 'required|in:aprobar,rechazar',
            'comentarios' => 'nullable|string'
        ]);

        $evaluacion = Evaluacion::with(['usuario', 'lider'])->find($id);

        if (!$evaluacion) {
            return response()->json(['message' => 'Evaluación no encontrada'], 404);
        }

        $nuevoEstado = $request->accion === 'aprobar' ? 3 : 4;
        $evaluacion->update([
            'ESTADO'        => $nuevoEstado,
            'FMODIFICACION' => now()->format('Y-m-d H:i:s')
        ]);

        $evento = $request->accion === 'aprobar' ? 'objetivos_aprobados' : 'objetivos_rechazados';

        // CORREGIDO: Se busca 'correo' en minúsculas en el modelo de usuario/líder
        $destinatario = $evaluacion->lider->correo ?? null;

        $correoEnviado = false;
        try {
            if ($destinatario) {
                Mail::to($destinatario)->send(
                    new NotificacionEvaluacionMail($evaluacion, $evento, $request->comentarios ?? '')
                );
                $correoEnviado = true;
            } else {
                Log::warning("No se envió correo para la evaluación ID {$evaluacion->ID}: El líder no tiene correo asignado.");
            }
        } catch (\Exception $e) {
            Log::error("Error al enviar correo de evaluación {$evaluacion->ID}: " . $e->getMessage());
        }

        return response()->json([
            'message'       => 'Respuesta registrada correctamente',
            'estado'        => $nuevoEstado,
            'correoEnviado' => $correoEnviado
        ], 200);
    }

    public function registrarAprobacionFinal(Request $request, $id): JsonResponse
    {
        $evaluacion = Evaluacion::with(['usuario', 'lider', 'objetivos', 'demq', 'mejen'])->find($id);

        if (!$evaluacion) {
            return response()->json(['message' => 'Evaluación no encontrada'], 404);
        }

        // 1. Cambiar estado a 5 (Aprobado/Finalizado)
        $evaluacion->update([
            'ESTADO'        => 5,
            'FMODIFICACION' => now()->format('Y-m-d H:i:s')
        ]);

        // 2. Generar archivo HTML resumido para adjuntar
        $htmlContent = view('emails.evaluaciones.revision_final', compact('evaluacion'))->render();
        $fileName = "Revision_Final_Evaluacion_{$evaluacion->ID}.html";
        $relativePath = "evaluaciones/adjuntos/{$evaluacion->ID}/{$fileName}";

        Storage::disk('local')->put($relativePath, $htmlContent);
        $fullPath = Storage::path($relativePath);

        // 3. Enviar Correo con el Adjunto
        $destinatario = $evaluacion->usuario->correo ?? null;
        $correoEnviado = false;

        try {
            if ($destinatario) {
                Mail::to($destinatario)
                    ->cc($evaluacion->lider->correo ?? [])
                    ->send(new RevisionFinalEvaluacionMail($evaluacion, $fullPath));
                $correoEnviado = true;
            }
        } catch (\Exception $e) {
            Log::error("Error al enviar correo final para evaluación {$evaluacion->ID}: " . $e->getMessage());
        }

        return response()->json([
            'message'       => 'Aprobación final registrada correctamente y correo enviado.',
            'correoEnviado' => $correoEnviado,
            'data'          => new EvaluacionResource($evaluacion)
        ], 200);
    }
}
