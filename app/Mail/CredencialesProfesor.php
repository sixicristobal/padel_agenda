<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CredencialesProfesor extends Mailable
{
    use Queueable, SerializesModels;

    public string $nombre;
    public string $email;
    public string $password;

    public function __construct(string $nombre, string $email, string $password)
    {
        $this->nombre = $nombre;
        $this->email = $email;
        $this->password = $password;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Tus credenciales de acceso - PADEL PRO',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.credenciales-profesor',
        );
    }
}
