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
        // Obtener el usuario evaluado con nombre completo exacto al Resource
        $usuario = $this->evaluacion->usuario;
        $nombreUsuario = $usuario && $usuario->exists
            ? trim("{$usuario->NOMBRE} {$usuario->APELLIDO1} {$usuario->APELLIDO2}")
            : 'Colaborador';

        // Obtener el líder con la misma estructura
        $lider = $this->evaluacion->lider;
        $nombreLider = $lider && $lider->exists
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
