<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AdjuntoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->ID,
            'idRegistro'  => $this->IDREGISTRO,
            'tRegistro'   => $this->TREGISTRO,
            'nombre'      => $this->ADDNAME,
            'tamano'      => $this->ADDSIZE,
            'tamanoMb'    => round($this->ADDSIZE / (1024 * 1024), 2) . ' MB',
            'fecha'       => $this->FCREACION,
            'idAutor'     => $this->IDAUTOR,
            'extension'   => $this->EXT,
            'esPublico'   => (bool) $this->ESPUBLICO,
            'esPrivado'   => !(bool) $this->ESPUBLICO,
            'ruta'        => $this->RUTA,
            'rutaUrl'     => $this->RUTAURL,
            'guid'        => $this->IDGUID,
            'autor'       => $this->whenLoaded('autor', function () {
                return [
                    'id'     => $this->autor->ID ?? null,
                    'nombre' => $this->autor->NOMBRE ?? $this->autor->nombre ?? 'N/A',
                ];
            }),
            'tipoRegistro' => $this->whenLoaded('tipoRegistro'),
        ];
    }
}
