<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ResetPasswordMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $resetUrl;
    public string $usuarioNombre;

    public function __construct(string $resetUrl, string $usuarioNombre)
    {
        $this->resetUrl = $resetUrl;
        $this->usuarioNombre = $usuarioNombre;
    }

    public function build()
    {
        return $this->subject('Restablecimiento de Contraseña - OB Group')
            ->view('emails.reset_password')
            ->with([
                'resetUrl' => $this->resetUrl,
                'usuarioNombre' => $this->usuarioNombre,
            ]);
    }
}
