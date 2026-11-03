<?php

namespace App\Mail;

use App\Models\JobApplication;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Sent to the careers inbox for every application, with the CV attached. */
class JobApplicationReceived extends Mailable
{
    public function __construct(public JobApplication $application) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->application->type->label().': '.$this->application->position.' - '.$this->application->name,
            replyTo: $this->application->email ? [$this->application->email] : [],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.job-application');
    }

    public function attachments(): array
    {
        return [
            Attachment::fromStorageDisk('local', $this->application->cv_path)->as($this->application->cv_name),
        ];
    }
}
