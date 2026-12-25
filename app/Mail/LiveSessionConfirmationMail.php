<?php

namespace App\Mail;

use App\Models\LiveSessionRegistration;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class LiveSessionConfirmationMail extends Mailable
{
    public function __construct(public LiveSessionRegistration $registration) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: config('live_session.email.subject.'.$this->registration->locale),
        );
    }

    public function content(): Content
    {
        return new Content(view: 'mail.live-session-confirmation');
    }
}
