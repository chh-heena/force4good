<?php

namespace App\Mail;

use App\Models\Volunteer;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CommunityJoinDecisionMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Volunteer $volunteer,
        public string $status,
    ) {}

    public function envelope(): Envelope
    {
        $subject = $this->status === 'accepted'
            ? 'Welcome to the Force4Good community'
            : 'We received your Force4Good community response';

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.community-join-decision',
        );
    }
}
