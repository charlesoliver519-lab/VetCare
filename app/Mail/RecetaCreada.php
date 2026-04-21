<?php
namespace App\Mail;

use App\Models\Receta;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RecetaCreada extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Receta $receta) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Tu mascota tiene una receta nueva — VetCare',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.receta-creada',
        );
    }
}