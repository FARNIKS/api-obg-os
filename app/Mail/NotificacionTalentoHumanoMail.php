<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class NotificacionTalentoHumanoMail extends Mailable
{
    use Queueable, SerializesModels;

    public $evaluacion;
    public $adjuntos;

    public function __construct($evaluacion, $adjuntos = [])
    {
        $this->evaluacion = $evaluacion;
        $this->adjuntos = $adjuntos;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Evaluación de Desempeño Finalizada - Notificación Talento Humano',
        );
    }

    public function content(): Content
    {
        $usuario = $this->evaluacion->usuario;
        $nombreUsuario = $usuario && $usuario->exists
            ? trim("{$usuario->NOMBRE} {$usuario->APELLIDO1} {$usuario->APELLIDO2}")
            : 'Colaborador';

        $puestoUsuario = $usuario?->puesto?->NOMBRE ?? 'Sin Cargo Asignado';

        $lider = $this->evaluacion->lider;
        $nombreLider = $lider && $lider->exists
            ? trim("{$lider->NOMBRE} {$lider->APELLIDO1} {$lider->APELLIDO2}")
            : 'Líder Asignado';

        $fInicio = optional($this->evaluacion->FINICIO)?->format('d/m/Y') ?? $this->evaluacion->FINICIO;
        $fFin = optional($this->evaluacion->FFIN)?->format('d/m/Y') ?? $this->evaluacion->FFIN;

        return new Content(
            view: 'emails.evaluaciones.notificacion_talento_humano',
            with: [
                'nombreUsuario' => $nombreUsuario,
                'puestoUsuario' => $puestoUsuario,
                'nombreLider'   => $nombreLider,
                'fInicio'       => $fInicio,
                'fFin'          => $fFin,
            ]
        );
    }

    public function attachments(): array
    {
        $attachments = [];

        if (!empty($this->adjuntos)) {
            foreach ($this->adjuntos as $adjunto) {
                $rutaRelativa = is_object($adjunto)
                    ? ($adjunto->RUTA ?? $adjunto->RUTA_ARCHIVO ?? null)
                    : ($adjunto['RUTA'] ?? $adjunto['RUTA_ARCHIVO'] ?? null);

                $nombreArchivo = is_object($adjunto)
                    ? ($adjunto->ADDNAME ?? $adjunto->NOMBRE_ORIGINAL ?? null)
                    : ($adjunto['ADDNAME'] ?? $adjunto['NOMBRE_ORIGINAL'] ?? null);

                if (!$rutaRelativa) {
                    continue;
                }

                $rutaAbsoluta = file_exists($rutaRelativa)
                    ? $rutaRelativa
                    : Storage::disk('public')->path($rutaRelativa);

                if (file_exists($rutaAbsoluta)) {
                    $attachments[] = Attachment::fromPath($rutaAbsoluta)
                        ->as($nombreArchivo ?? basename($rutaAbsoluta));
                }
            }
        }

        return $attachments;
    }
}
