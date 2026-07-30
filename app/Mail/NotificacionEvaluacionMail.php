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
            subject: 'Notificación de Evaluación',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.evaluaciones.notificacion',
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
