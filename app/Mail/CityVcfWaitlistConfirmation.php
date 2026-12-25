<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CityVcfWaitlistConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $city,
        public string $businessName,
        public ?string $whatsappUrl,
        public int $count = 0,
        public ?string $email = null,
        public int $target = 1000,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "You're on the {$this->city} FindMe waitlist",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail',
            with: [
                'city' => $this->city,
                'businessName' => $this->businessName,
                'whatsappUrl' => $this->whatsappUrl,
                'count' => $this->count,
                'email' => $this->email,
                'target' => $this->target,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
