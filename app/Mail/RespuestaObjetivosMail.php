<?php

namespace App\Mail;

use App\Models\Evaluacion;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RespuestaObjetivosMail extends Mailable
{
    use Queueable, SerializesModels;

    public $evaluacion;
    public $accion;
    public $comentarios;

    public function __construct(Evaluacion $evaluacion, string $accion, ?string $comentarios = null)
    {
        $this->evaluacion = $evaluacion;
        $this->accion = $accion;
        $this->comentarios = $comentarios;
    }

    public function build()
    {
        // 1. Obtener el nombre completo del colaborador igual que en el Resource
        $usuario = $this->evaluacion->usuario;
        $nombreUsuario = $usuario
            ? trim("{$usuario->NOMBRE} {$usuario->APELLIDO1} {$usuario->APELLIDO2}")
            : 'Colaborador';

        // Opcional: Si también quieres el del líder limpio para la vista
        $lider = $this->evaluacion->lider;
        $nombreLider = $lider
            ? trim("{$lider->NOMBRE} {$lider->APELLIDO1} {$lider->APELLIDO2}")
            : 'Líder';

        $asunto = $this->accion === 'aprobar'
            ? "¡Objetivos Aprobados por el Colaborador! — {$nombreUsuario}"
            : "Ajustes Solicitados en Objetivos — {$nombreUsuario}";

        return $this->subject($asunto)
            ->view('emails.evaluaciones.respuesta_objetivos_lider')
            ->with([
                'nombreUsuario' => $nombreUsuario,
                'nombreLider' => $nombreLider,
            ]);
    }
}
