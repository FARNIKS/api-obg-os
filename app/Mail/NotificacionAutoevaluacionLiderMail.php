<?php

namespace App\Mail;

use App\Models\Evaluacion;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NotificacionAutoevaluacionLiderMail extends Mailable
{
    use Queueable, SerializesModels;

    public Evaluacion $evaluacion;

    public function __construct(Evaluacion $evaluacion)
    {
        $this->evaluacion = $evaluacion;
    }

    public function envelope(): Envelope
    {
        // Procesamos el nombre del colaborador para usarlo dinámicamente en el asunto
        $usuario = $this->evaluacion->usuario;
        $nombreColaborador = ($usuario && $usuario->exists)
            ? trim("{$usuario->NOMBRE} {$usuario->APELLIDO1} {$usuario->APELLIDO2}")
            : 'El colaborador';

        return new Envelope(
            subject: "Autoevaluación Completada - {$nombreColaborador}",
        );
    }

    public function content(): Content
    {
        // Procesamos el nombre completo del líder
        $lider = $this->evaluacion->lider;
        $nombreLider = ($lider && $lider->exists)
            ? trim("{$lider->NOMBRE} {$lider->APELLIDO1} {$lider->APELLIDO2}")
            : 'Líder';

        // Procesamos el nombre completo del colaborador
        $usuario = $this->evaluacion->usuario;
        $nombreColaborador = ($usuario && $usuario->exists)
            ? trim("{$usuario->NOMBRE} {$usuario->APELLIDO1} {$usuario->APELLIDO2}")
            : 'Colaborador';

        return new Content(
            view: 'emails.evaluaciones.notificacion_autoevaluacion_lider',
            with: [
                'nombreLider'       => $nombreLider,
                'nombreColaborador' => $nombreColaborador,
            ]
        );
    }
}
