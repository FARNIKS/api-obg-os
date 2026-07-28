<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Puesto;
use App\Http\Requests\StorePuestoRequest;
use App\Http\Requests\UpdatePuestoRequest;
use App\Http\Resources\PuestoResource;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use PhpOffice\PhpSpreadsheet\IOFactory;

class PuestoController extends Controller
{
    /**
     * Listar todos los puestos activos.
     */
    public function index(): AnonymousResourceCollection
    {
        $puestos = Puesto::where('ESTADO', 1)->get();
        return PuestoResource::collection($puestos);
    }

    /**
     * Crear un nuevo puesto.
     */
    public function store(StorePuestoRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['ESTADO'] = $data['ESTADO'] ?? 1;

        $puesto = Puesto::create($data);

        return response()->json([
            'message' => 'Puesto creado exitosamente',
            'data'    => new PuestoResource($puesto)
        ], 201);
    }

    /**
     * Mostrar un puesto en específico.
     */
    public function show($id): JsonResponse
    {
        $puesto = Puesto::find($id);

        if (!$puesto || !$puesto->ESTADO) {
            return response()->json(['message' => 'Puesto no encontrado'], 404);
        }

        return response()->json([
            'data' => new PuestoResource($puesto)
        ], 200);
    }

    /**
     * Actualizar datos de un puesto.
     */
    public function update(UpdatePuestoRequest $request, $id): JsonResponse
    {
        $puesto = Puesto::find($id);

        if (!$puesto) {
            return response()->json(['message' => 'Puesto no encontrado'], 404);
        }

        $puesto->update($request->validated());

        return response()->json([
            'message' => 'Puesto actualizado exitosamente',
            'data'    => new PuestoResource($puesto)
        ], 200);
    }

    /**
     * Eliminar (Desactivar) puesto por ID.
     */
    public function destroy($id): JsonResponse
    {
        $puesto = Puesto::find($id);

        if (!$puesto) {
            return response()->json(['message' => 'Puesto no encontrado'], 404);
        }

        // Si tiene usuarios asociados, se desactiva
        $puesto->ESTADO = 0;
        $puesto->save();

        return response()->json(['message' => 'Puesto desactivado correctamente'], 200);
    }

    /**
     * Importar puestos masivamente desde Excel o CSV.
     */
    public function import(Request $request): JsonResponse
    {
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
            $filePath = $file->getPathname();

            $spreadsheet = IOFactory::load($filePath);
            $sheet = $spreadsheet->getActiveSheet();
            $rows = $sheet->toArray();

            $contador = 0;

            foreach ($rows as $index => $row) {
                if ($index === 0) continue; // Omitir cabecera

                $codigo = isset($row[0]) ? trim((string)$row[0]) : null;
                $nombre = isset($row[1]) ? trim((string)$row[1]) : null;

                if (!empty($nombre)) {
                    Puesto::create([
                        'NOMBRE' => $nombre,
                        'IDAX'   => !empty($codigo) ? $codigo : null,
                        'ESTADO' => 1,
                    ]);
                    $contador++;
                }
            }

            return response()->json([
                'message' => "¡Se importaron {$contador} puestos exitosamente!",
                'data'    => null
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Ocurrió un error al procesar el archivo.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}
