<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;

class NotificacionEvaluacionMail extends Mailable
{
    use Queueable, SerializesModels;

    public $evaluacion;
    public $adjuntos;

    public function __construct($evaluacion, $adjuntos)
    {
        $this->evaluacion = $evaluacion;
        $this->adjuntos = $adjuntos;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Notificación de Evaluación de Desempeño',
        );
    }

    public function content(): Content
    {
        // Procesamos los nombres completos usando la misma estructura de tus Resources
        $usuario = $this->evaluacion->usuario;
        $nombreUsuario = $usuario && $usuario->exists
            ? trim("{$usuario->NOMBRE} {$usuario->APELLIDO1} {$usuario->APELLIDO2}")
            : 'Colaborador';

        $lider = $this->evaluacion->lider;
        $nombreLider = $lider && $lider->exists
            ? trim("{$lider->NOMBRE} {$lider->APELLIDO1} {$lider->APELLIDO2}")
            : 'Líder Asignado';

        // Formateamos las fechas de inicio y fin de la evaluación de forma segura
        $fInicio = optional($this->evaluacion->FINICIO)?->format('d/m/Y') ?? $this->evaluacion->FINICIO;
        $fFin = optional($this->evaluacion->FFIN)?->format('d/m/Y') ?? $this->evaluacion->FFIN;

        return new Content(
            view: 'emails.evaluaciones.notificacion',
            with: [
                'nombreUsuario' => $nombreUsuario,
                'nombreLider' => $nombreLider,
                'fInicio' => $fInicio,
                'fFin' => $fFin,
            ]
        );
    }

    public function attachments(): array
    {
        $attachments = [];

        if ($this->adjuntos && count($this->adjuntos) > 0) {
            foreach ($this->adjuntos as $adjunto) {
                if (!empty($adjunto->RUTA) && file_exists($adjunto->RUTA)) {
                    $attachments[] = Attachment::fromPath($adjunto->RUTA)
                        ->as($adjunto->ADDNAME);
                }
            }
        }

        return $attachments;
    }
}
