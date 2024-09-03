<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CertificateSharingMail extends Mailable
{
    use Queueable, SerializesModels;

    private Authenticatable $user;
    private array $certificates;

    /**
     * Create a new message instance.
     */
    public function __construct(Authenticatable $user, array $certificates)
    {
        $this->user = $user;
        $this->certificates = $certificates;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Certificates',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.certificate.sharing',
            with: [
                'user' => $this->user,
                'certificates' => $this->certificates,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
