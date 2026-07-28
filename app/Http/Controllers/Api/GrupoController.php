<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Grupo;
use App\Http\Requests\StoreGrupoRequest;
use App\Http\Requests\UpdateGrupoRequest;
use App\Http\Resources\GrupoResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\IOFactory;

class GrupoController extends Controller
{
    /**
     * Listar todos los grupos.
     */
    public function index(): AnonymousResourceCollection
    {
        $grupos = Grupo::all();
        return GrupoResource::collection($grupos);
    }

    /**
     * Crear un nuevo grupo.
     */
    public function store(StoreGrupoRequest $request): JsonResponse
    {
        $grupo = Grupo::create($request->validated());

        return response()->json([
            'message' => 'Grupo creado exitosamente',
            'data'    => new GrupoResource($grupo)
        ], 201);
    }

    /**
     * Mostrar un grupo específico.
     */
    public function show($id): JsonResponse
    {
        $grupo = Grupo::find($id);

        if (!$grupo) {
            return response()->json(['message' => 'Grupo no encontrado'], 404);
        }

        return response()->json([
            'data' => new GrupoResource($grupo)
        ], 200);
    }

    /**
     * Actualizar un grupo.
     */
    public function update(UpdateGrupoRequest $request, $id): JsonResponse
    {
        $grupo = Grupo::find($id);

        if (!$grupo) {
            return response()->json(['message' => 'Grupo no encontrado'], 404);
        }

        $grupo->update($request->validated());

        return response()->json([
            'message' => 'Grupo actualizado exitosamente',
            'data'    => new GrupoResource($grupo)
        ], 200);
    }

    /**
     * Eliminar un grupo por ID.
     */
    public function destroy($id): JsonResponse
    {
        $grupo = Grupo::find($id);

        if (!$grupo) {
            return response()->json(['message' => 'Grupo no encontrado'], 404);
        }

        // En lugar de $grupo->delete(), cambiamos su estado a inactivo
        $grupo->ESTADO = 0; // o false / 'INACTIVO' según el tipo de dato
        $grupo->save();

        return response()->json(['message' => 'Grupo desactivado correctamente'], 200);
    }

    /**
     * Importar grupos masivamente desde un archivo Excel o CSV.
     */
    /**
     * Importar grupos masivamente desde un archivo Excel o CSV.
     */
    public function import(Request $request): JsonResponse
    {
        // 1. Validar que venga el archivo bajo el campo 'excel'
        $request->validate([
            'excel' => 'required|file|mimes:xlsx,xls,csv,txt|max:5120',
        ]);

        try {
            if (!$request->hasFile('excel') || !$request->file('excel')->isValid()) {
                return response()->json([
                    'message' => 'El archivo no fue subido correctamente o está dañado.'
                ], 400);
            }

            $file = $request->file('excel');

            // Usamos getPathname() para obtener la ruta temporal real del archivo subido por PHP
            $filePath = $file->getPathname();

            // Cargar el archivo usando PhpSpreadsheet
            $spreadsheet = IOFactory::load($filePath);
            $sheet = $spreadsheet->getActiveSheet();
            $rows = $sheet->toArray();

            $contador = 0;

            // Iterar sobre las filas
            foreach ($rows as $index => $row) {
                // Omitir la cabecera (primera fila)
                if ($index === 0) {
                    continue;
                }

                $codigo = isset($row[0]) ? trim((string)$row[0]) : null;
                $nombre = isset($row[1]) ? trim((string)$row[1]) : null;

                // Validar que al menos tenga el nombre del grupo
                if (!empty($nombre)) {
                    Grupo::create([
                        'NOMBRE' => $nombre,
                        'IDAX'   => !empty($codigo) ? $codigo : null,
                        'ESTADO' => 1,
                    ]);
                    $contador++;
                }
            }

            return response()->json([
                'message' => "¡Se importaron {$contador} grupos exitosamente desde el archivo!",
                'data'    => null
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Ocurrió un error al procesar el archivo.',
                'error'   => $e->getMessage(),
                'file'    => $e->getFile(),
                'line'    => $e->getLine(),
                'trace'   => $e->getTraceAsString()
            ], 500);
        }
    }
}
