<?php

namespace App\Mail;

use App\Models\TourRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TourSubmitted extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public TourRequest $tour) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New NAAS tour request — '.$this->tour->name,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.tour',
            text: 'emails.tour-text',
        );
    }
}
