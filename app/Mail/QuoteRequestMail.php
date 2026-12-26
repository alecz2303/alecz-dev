<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class QuoteRequestMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param  array{type: string, goal: string, description?: ?string, name: string, email: string, whatsapp?: ?string}  $data
     */
    public function __construct(
        public array $data,
        public string $mailLocale = 'es',
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: __('ui.quote.mail_subject', [], $this->mailLocale),
            replyTo: [new Address($this->data['email'], $this->data['name'])],
        );
    }

    public function content(): Content
    {
        $typeLabel = __('ui.quote.types.'.$this->data['type'].'.title', [], $this->mailLocale);
        $goalLabel = __('ui.quote.goals.'.$this->data['goal'], [], $this->mailLocale);

        return new Content(
            view: 'emails.quote-request',
            with: [
                'data' => $this->data,
                'typeLabel' => $typeLabel,
                'goalLabel' => $goalLabel,
                'labels' => __('ui.quote.review', [], $this->mailLocale),
            ],
        );
    }
}
