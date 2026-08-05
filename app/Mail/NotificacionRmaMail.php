<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;
use App\Models\Evaluacion;

class NotificacionRmaMail extends Mailable
{
    use Queueable, SerializesModels;

    public $evaluacion;
    public $adjuntos;

    public function __construct(Evaluacion $evaluacion, $adjuntos = [])
    {
        $this->evaluacion = $evaluacion;
        $this->adjuntos = $adjuntos;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '📋 Seguimiento de Objetivos — Revisión de Medio Año (RMA)',
        );
    }

    public function content(): Content
    {
        // Concatenación exacta de nombres y apellidos según la estructura de tu BD
        $usuario = $this->evaluacion->usuario;
        $colaboradorNombre = $usuario && $usuario->exists
            ? trim("{$usuario->NOMBRE} {$usuario->APELLIDO1} {$usuario->APELLIDO2}")
            : 'Colaborador';

        $lider = $this->evaluacion->lider;
        $liderNombre = $lider && $lider->exists
            ? trim("{$lider->NOMBRE} {$lider->APELLIDO1} {$lider->APELLIDO2}")
            : 'Líder Asignado';

        $urlEvaluaciones = env('FRONTEND_URL', config('app.url')) . '/evaluaciones';

        return new Content(
            view: 'emails.evaluaciones.rma',
            with: [
                'colaboradorNombre' => $colaboradorNombre,
                'liderNombre'       => $liderNombre,
                'urlEvaluaciones'   => $urlEvaluaciones,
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
