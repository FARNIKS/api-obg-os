<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Adjunto;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Mail\Mailable;

class MailSenderController extends Controller
{
    /**
     * Método estático y reutilizable para enviar cualquier Mailable cargando sus adjuntos desde BD
     */
    public static function enviarConAdjuntos(string $emailDestino, Mailable $mailable, $idRegistro, $tRegistro): bool
    {
        try {
            // 1. Consultar adjuntos asociados al registro (ej. ID de evaluación)
            $adjuntos = Adjunto::where('IDREGISTRO', $idRegistro)
                ->where('TREGISTRO', $tRegistro)
                ->get();

            // 2. Asignar los adjuntos dinámicamente si el Mailable expone el setter
            if (method_exists($mailable, 'setAdjuntos')) {
                $mailable->setAdjuntos($adjuntos);
            }

            // 3. Enviar el correo
            Mail::to($emailDestino)->send($mailable);

            return true;
        } catch (\Exception $e) {
            Log::error("Error enviando correo con adjuntos a {$emailDestino}: " . $e->getMessage());
            return false;
        }
    }
}
