<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MailSender extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $subject;
    public $body;
    public $resumePath;

    /**
     * Create a new message instance.
     */
    public function __construct($subject, $body, $resumePath)
    {
        $this->subject = $subject;
        $this->body = $body;
        $this->resumePath = $resumePath;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.mail_template',
            with: [
                'body' => $this->body,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        if ($this->resumePath && file_exists($this->resumePath)) {
            return [
                \Illuminate\Mail\Mailables\Attachment::fromPath($this->resumePath)
                    ->as('salmanul-faris-resume.pdf')
                    ->withMime('application/pdf'),
            ];
        }

        return [];
    }
}
