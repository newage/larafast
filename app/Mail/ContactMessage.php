<?php

namespace App\Mail;

use App\Http\Requests\ContactRequest;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class ContactMessage extends Mailable
{
    public function __construct(
        public readonly ?string $name,
        public readonly string $email,
        public readonly ?string $body,
        /** @var list<string> */
        public readonly array $services = [],
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [new Address($this->email, $this->name ?: null)],
            subject: 'Mam proces, który wymaga automatyzacji.',
        );
    }

    public function content(): Content
    {
        return new Content(text: 'mail.contact', with: ['serviceLabels' => $this->serviceLabels()]);
    }

    /**
     * The selected services as the visitor saw them on the form.
     *
     * @return list<string>
     */
    private function serviceLabels(): array
    {
        return array_map(fn (string $service): string => ContactRequest::SERVICES[$service], $this->services);
    }
}
