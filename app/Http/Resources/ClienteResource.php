<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ClienteResource extends JsonResource
{
    /**
     * Devuelve el valor o el texto de reemplazo si viene null, vacío o "N/A"
     */
    private function formatValue(?string $value, string $defaultText): string
    {
        $trimmed = trim((string) $value);
        if ($trimmed === '' || strtoupper($trimmed) === 'N/A') {
            return $defaultText;
        }
        return $trimmed;
    }

    public function toArray(Request $request): array
    {
        // 1. Manejo dinámico de Supervisor (Texto e ID)
        $supervisorNombre = 'Sin supervisor';
        $idSup = $this->ID_SUP ?? $this->id_sup ?? null;

        if ($this->relationLoaded('supervisor') && $this->supervisor) {
            $nombreComp = trim("{$this->supervisor->NOMBRE} {$this->supervisor->APELLIDO1} {$this->supervisor->APELLIDO2}");
            $supervisorNombre = $this->formatValue($nombreComp, 'Sin supervisor');
            $idSup = $this->supervisor->ID ?? $this->supervisor->id ?? $idSup;
        }

        // 2. Manejo de Celular / Teléfono de Oficina
        $telefono = $this->formatValue($this->CELULAR, '')
            ?: $this->formatValue($this->TELOFICINA, '');
        if ($telefono === '') {
            $telefono = 'Sin celular / teléfono';
        }

        // 3. Manejo de País (Texto e ID)
        $idPais = $this->ID_PAIS ?? $this->id_pais ?? null;
        $paisNombre = 'Sin país';

        if ($this->relationLoaded('pais') && $this->pais) {
            $paisNombre = $this->formatValue($this->pais->NOMBRE, 'Sin país');
            $idPais = $this->pais->ID ?? $this->pais->id ?? $idPais;
        }

        return [
            'id' => $this->ID ?? 'Sin ID',
            'nombre' => $this->formatValue($this->NOMBRE, 'Sin nombre / empresa'),
            'contacto' => $this->formatValue($this->CONTACTO, 'Sin contacto'),
            'puesto' => $this->formatValue($this->PUESTO, 'Sin puesto / cargo'),
            'correo' => $this->formatValue($this->CORREO, 'Sin correo'),
            'celular' => $telefono,
            'telOficina' => $this->TELOFICINA ?? '',

            // 🔑 Llaves foráneas explícitas para poblar los formularios
            'id_pais' => $idPais ? (string)$idPais : '',
            'id_sup'  => $idSup ? (string)$idSup : '',

            'observacion' => $this->OBSERVACION && strtoupper(trim($this->OBSERVACION)) !== 'N/A'
                ? nl2br(e($this->OBSERVACION))
                : 'Sin observación',

            'pais' => [
                'id' => $idPais ? (string)$idPais : '',
                'nombre' => $paisNombre,
            ],

            'supervisor' => $supervisorNombre,
        ];
    }
}
