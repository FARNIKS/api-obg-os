<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Adjunto;
use App\Models\Evaluacion;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class AdjuntoController extends Controller
{
    const TREGISTRO_EVALUACION = 2;
    const DIRECTORIO_SUBIDA = 'C:\OBGOSFiles\EVALUACIONES\Adjuntos';

    /**
     * Sube y registra un nuevo archivo adjunto (hasta 500MB)
     */
    public function upload(Request $request)
    {
        $request->validate([
            'file'       => 'required|file|max:512000', // 500 MB máximo
            'idRegistro' => 'required|integer',
            'idAutor'    => 'nullable|integer',
            'esPublico'  => 'nullable|boolean',
        ]);

        try {
            $file = $request->file('file');
            $idRegistro = $request->input('idRegistro');

            // 1. Obtener autor
            $idAutor = $request->input('idAutor');
            if (!$idAutor) {
                $evaluacion = Evaluacion::find($idRegistro);
                $idAutor = $evaluacion?->ID_AUTOR ?? $evaluacion?->ID_USUARIO ?? 1;
            }

            // 2. Visibilidad (1: Público, 0: Privado)
            $esPublico = $request->has('esPublico') ? (int) $request->boolean('esPublico') : 1;

            // 3. Procesar archivo
            $nombreOriginal = $file->getClientOriginalName();
            $extension = strtolower($file->getClientOriginalExtension());
            $tamanio = $file->getSize();
            $idGuid = strtoupper((string) Str::uuid());
            $nombreGuardado = time() . '_' . $idGuid . '.' . $extension;

            // Directorio físico
            $carpetaDestino = self::DIRECTORIO_SUBIDA . DIRECTORY_SEPARATOR . $idRegistro;

            if (!file_exists($carpetaDestino)) {
                mkdir($carpetaDestino, 0777, true);
            }

            $file->move($carpetaDestino, $nombreGuardado);
            $rutaAbsoluta = $carpetaDestino . DIRECTORY_SEPARATOR . $nombreGuardado;

            // 4. Guardar registro
            $adjunto = new Adjunto();
            $adjunto->IDREGISTRO = $idRegistro;
            $adjunto->TREGISTRO  = self::TREGISTRO_EVALUACION;
            $adjunto->ADDNAME    = $nombreOriginal;
            $adjunto->ADDSIZE    = $tamanio;
            $adjunto->FCREACION  = now()->format('Y-m-d H:i:s');
            $adjunto->IDAUTOR    = $idAutor;
            $adjunto->EXT        = $extension;
            $adjunto->ESPUBLICO  = $esPublico;
            $adjunto->RUTA       = $rutaAbsoluta;
            $adjunto->RUTAURL    = "https://crc.obgroup.systems:5557/OBGOSFiles/EVALUACIONES/Adjuntos/{$idRegistro}/{$nombreGuardado}";
            $adjunto->IDGUID     = $idGuid;
            $adjunto->save();

            return response()->json([
                'success' => true,
                'message' => 'Archivo adjuntado correctamente.',
                'data'    => $adjunto,
                'adjunto' => $adjunto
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
     * Obtener lista de adjuntos pertenecientes a un registro
     */
    public function getByRegistro($idRegistro)
    {
        try {
            $adjuntos = Adjunto::where('IDREGISTRO', $idRegistro)
                ->where('TREGISTRO', self::TREGISTRO_EVALUACION)
                ->get();

            // Retornamos 'data' y 'adjuntos' para asegurar compatibilidad con cualquier cliente HTTP en React
            return response()->json([
                'success'  => true,
                'data'     => $adjuntos,
                'adjuntos' => $adjuntos
            ], 200);
        } catch (\Exception $e) {
            Log::error('Error al obtener adjuntos: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al consultar adjuntos: ' . $e->getMessage(),
                'data'    => [],
                'adjuntos' => []
            ], 500);
        }
    }

    /**
     * Eliminar adjunto de BD y del sistema de archivos
     */
    public function destroy($id)
    {
        try {
            $adjunto = Adjunto::find($id);

            if (!$adjunto) {
                return response()->json(['success' => false, 'message' => 'Adjunto no encontrado'], 404);
            }

            if (file_exists($adjunto->RUTA)) {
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
}
