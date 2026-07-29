<?php

namespace App\Mail;

use App\Models\Evaluacion;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NotificacionEvaluacionMail extends Mailable
{
    use Queueable, SerializesModels;

    public Evaluacion $evaluacion;
    public string $tipoEvento;
    public string $mensajeCustom;

    public function __construct(Evaluacion $evaluacion, string $tipoEvento, string $mensajeCustom = '')
    {
        // Cargamos las relaciones clave para garantizar que estén disponibles en la vista
        $this->evaluacion = $evaluacion->loadMissing(['objetivos', 'usuario', 'lider']);
        $this->tipoEvento = $tipoEvento;
        $this->mensajeCustom = $mensajeCustom;
    }

    public function envelope(): Envelope
    {
        $asunto = match ($this->tipoEvento) {
            'objetivos_creados'   => 'Asignación de Objetivos de Evaluación',
            'objetivos_aprobados' => 'Objetivos de Evaluación Aprobados',
            'objetivos_rechazados' => 'Objetivos de Evaluación Rechazados / En Revisión',
            'aprobacion_final'    => 'Aprobación Final de Evaluación de Desempeño',
            default               => 'Notificación de Evaluación de Desempeño',
        };

        return new Envelope(
            subject: $asunto,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.evaluaciones.notificacion',
            with: [
                'evaluacion'    => $this->evaluacion,
                'tipoEvento'    => $this->tipoEvento,
                'mensajeCustom' => $this->mensajeCustom,
            ]
        );
    }
}
