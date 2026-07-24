<?php

namespace App\Mail;

use App\Models\Evaluacion;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RevisionFinalEvaluacionMail extends Mailable
{
    use Queueable, SerializesModels;

    public Evaluacion $evaluacion;
    public string $rutaAdjunto;

    public function __construct(Evaluacion $evaluacion, string $rutaAdjunto)
    {
        $this->evaluacion = $evaluacion;
        $this->rutaAdjunto = $rutaAdjunto;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Revisión Final de Evaluación de Desempeño - ID ' . $this->evaluacion->ID,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.evaluaciones.revision_final',
            with: [
                'evaluacion' => $this->evaluacion,
            ]
        );
    }

    public function attachments(): array
    {
        // Adjunta el archivo HTML/PDF generado en el disco
        return [
            Attachment::fromPath($this->rutaAdjunto)
                ->as("Revision_Final_Evaluacion_{$this->evaluacion->ID}.html")
                ->withMime('text/html'),
        ];
    }
}
