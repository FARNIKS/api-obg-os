<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Adjunto;
use App\Models\Evaluacion;
use App\Http\Requests\StoreAdjuntoRequest;
use App\Http\Resources\AdjuntoResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class AdjuntoController extends Controller
{
    const TREGISTRO_EVALUACION = 2;
    const DIRECTORIO_SUBIDA = 'C:\OBGOSFiles\EVALUACIONES\Adjuntos';
    const URL_BASE_ARCHIVOS = 'https://crc.obgroup.systems:5557/OBGOS/Files/EVALUACIONES/Adjuntos';

    /**
     * Obtener los adjuntos de un registro específico (Modo con API Resource)
     */
    public function index(Request $request): JsonResponse
    {
        $request->validate([
            'idRegistro' => 'required|integer',
            'tRegistro'  => 'nullable|integer',
        ]);

        $tRegistro = $request->input('tRegistro', self::TREGISTRO_EVALUACION);

        $adjuntos = Adjunto::with(['autor'])
            ->where('IDREGISTRO', $request->idRegistro)
            ->where('TREGISTRO', $tRegistro)
            ->get();

        return response()->json([
            'success'  => true,
            'data'     => AdjuntoResource::collection($adjuntos),
            'adjuntos' => AdjuntoResource::collection($adjuntos)
        ], 200);
    }

    /**
     * Alias legacy para clientes React existentes
     */
    public function getByRegistro($idRegistro): JsonResponse
    {
        try {
            $adjuntos = Adjunto::where('IDREGISTRO', $idRegistro)
                ->where('TREGISTRO', self::TREGISTRO_EVALUACION)
                ->get();

            return response()->json([
                'success'  => true,
                'data'     => AdjuntoResource::collection($adjuntos),
                'adjuntos' => AdjuntoResource::collection($adjuntos)
            ], 200);
        } catch (\Exception $e) {
            Log::error('Error al obtener adjuntos: ' . $e->getMessage());
            return response()->json([
                'success'  => false,
                'message'  => 'Error al consultar adjuntos: ' . $e->getMessage(),
                'data'     => [],
                'adjuntos' => []
            ], 500);
        }
    }

    /**
     * Subida individual legacy (endpoint `upload`)
     */
    public function upload(Request $request): JsonResponse
    {
        $request->validate([
            'file'       => 'required|file|max:512000', // 500 MB máximo por archivo
            'idRegistro' => 'required|integer',
            'idAutor'    => 'nullable|integer',
            'esPublico'  => 'nullable',
            'esPrivado'  => 'nullable',
        ]);

        try {
            $file = $request->file('file');
            $idRegistro = $request->input('idRegistro');
            $tRegistro = $request->input('tRegistro', self::TREGISTRO_EVALUACION);

            // Determinar si es público
            $esPublico = $this->determinarEsPublico($request);

            $adjunto = self::guardarArchivoFisicoYModelo(
                $file,
                $idRegistro,
                $tRegistro,
                $request->input('idAutor'),
                $esPublico
            );

            return response()->json([
                'success' => true,
                'message' => 'Archivo adjuntado correctamente.',
                'data'    => new AdjuntoResource($adjunto),
                'adjunto' => new AdjuntoResource($adjunto)
            ], 201);
        } catch (\Exception $e) {
            Log::error('Error al subir adjunto: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al procesar el archivo en el servidor: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Subida masiva basada en StoreAdjuntoRequest (múltiples archivos)
     */
    public function store(StoreAdjuntoRequest $request): JsonResponse
    {
        try {
            $idRegistro = $request->input('idRegistro');
            $tRegistro  = $request->input('tRegistro', self::TREGISTRO_EVALUACION);
            $esPublico  = $this->determinarEsPublico($request);

            $adjuntosCreados = self::guardarAdjuntosDesdeRequest(
                $request->file('adjuntos'),
                $idRegistro,
                $tRegistro,
                $request->input('idAutor'),
                $esPublico
            );

            return response()->json([
                'success'  => true,
                'message'  => 'Archivos adjuntados correctamente.',
                'data'     => AdjuntoResource::collection($adjuntosCreados),
                'adjuntos' => AdjuntoResource::collection($adjuntosCreados)
            ], 201);
        } catch (\Exception $e) {
            Log::error('Error en store de adjuntos: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Ocurrió un error al guardar los adjuntos: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Eliminar adjunto de la BD y del sistema de archivos físico
     */
    public function destroy($id): JsonResponse
    {
        try {
            $adjunto = Adjunto::find($id);

            if (!$adjunto) {
                return response()->json(['success' => false, 'message' => 'Adjunto no encontrado'], 404);
            }

            // Eliminar archivo físico
            if ($adjunto->RUTA && file_exists($adjunto->RUTA)) {
                @unlink($adjunto->RUTA);
            }

            $adjunto->delete();

            return response()->json([
                'success' => true,
                'message' => 'Adjunto eliminado correctamente'
            ], 200);
        } catch (\Exception $e) {
            Log::error('Error al eliminar adjunto: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar el adjunto: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * 🛠️ MÉTODO ESTÁTICO REUTILIZABLE PARA OTROS CONTROLADORES / MAILERS
     */
    public static function guardarAdjuntosDesdeRequest(
        array $files,
        int $idRegistro,
        int $tRegistro = self::TREGISTRO_EVALUACION,
        ?int $idAutor = null,
        int $esPublico = 1
    ): array {
        $registrosAdjuntos = [];

        foreach ($files as $file) {
            $registrosAdjuntos[] = self::guardarArchivoFisicoYModelo(
                $file,
                $idRegistro,
                $tRegistro,
                $idAutor,
                $esPublico
            );
        }

        return $registrosAdjuntos;
    }

    /**
     * Función interna helper para la persistencia física en el servidor empresarial
     */
    private static function guardarArchivoFisicoYModelo($file, int $idRegistro, int $tRegistro, ?int $idAutor, int $esPublico): Adjunto
    {
        // 1. Obtener ID de autor si no se envió
        if (!$idAutor) {
            $evaluacion = Evaluacion::find($idRegistro);
            $idAutor = Auth::id() ?? $evaluacion?->IDLIDER ?? $evaluacion?->ID_USUARIO ?? 1;
        }

        // 2. Procesar datos del archivo
        $nombreOriginal = $file->getClientOriginalName();
        $extension      = strtolower($file->getClientOriginalExtension());
        $tamanio        = $file->getSize();
        $idGuid         = strtoupper((string) Str::uuid());
        $nombreGuardado = time() . '_' . $idGuid . '.' . $extension;

        // 3. Crear directorio en el servidor si no existe
        $carpetaDestino = self::DIRECTORIO_SUBIDA . DIRECTORY_SEPARATOR . $idRegistro;

        if (!file_exists($carpetaDestino)) {
            mkdir($carpetaDestino, 0777, true);
        }

        // 4. Mover el archivo a la ruta física
        $file->move($carpetaDestino, $nombreGuardado);
        $rutaAbsoluta = $carpetaDestino . DIRECTORY_SEPARATOR . $nombreGuardado;

        // 5. Instanciar y guardar en BD
        $adjunto = new Adjunto();
        $adjunto->IDREGISTRO = $idRegistro;
        $adjunto->TREGISTRO  = $tRegistro;
        $adjunto->ADDNAME    = $nombreOriginal;
        $adjunto->ADDSIZE    = $tamanio;
        $adjunto->FCREACION  = now()->format('Y-m-d H:i:s');
        $adjunto->IDAUTOR    = $idAutor;
        $adjunto->EXT        = $extension;
        $adjunto->ESPUBLICO  = $esPublico;
        $adjunto->RUTA       = $rutaAbsoluta;
        $adjunto->RUTAURL    = self::URL_BASE_ARCHIVOS . "/{$idRegistro}/{$nombreGuardado}";
        $adjunto->IDGUID     = $idGuid;
        $adjunto->save();

        return $adjunto;
    }

    /**
     * Parsea la visibilidad según toggle esPrivado o esPublico
     */
    private function determinarEsPublico(Request $request): int
    {
        if ($request->has('esPrivado')) {
            $isPrivado = filter_var($request->input('esPrivado'), FILTER_VALIDATE_BOOLEAN);
            return $isPrivado ? 0 : 1;
        }

        if ($request->has('esPublico')) {
            return (int) $request->boolean('esPublico');
        }

        return 1; // Por defecto público
    }
}
