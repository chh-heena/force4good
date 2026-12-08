<?php

namespace App\Mail;

use App\Models\Volunteer;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CommunityInviteMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Volunteer $volunteer,
        public string $inviteUrl,
        public string $acceptUrl,
        public string $declineUrl,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your Force4Good certificate — join the community',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.community-invite',
        );
    }
}
