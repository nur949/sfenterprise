<?php

namespace App\Mail;

use App\Models\DealerApplication;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Heads-up for a new dealership application. Bank details and ID documents stay in the admin, not in email. */
class DealerApplicationReceived extends Mailable
{
    public function __construct(public DealerApplication $application) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Dealership application: '.$this->application->business_name.' - '.$this->application->owner_name);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.dealer-application');
    }
}
