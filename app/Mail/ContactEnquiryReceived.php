<?php

namespace App\Mail;

use App\Models\ContactEnquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactEnquiryReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public ContactEnquiry $enquiry) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->enquiry->type === 'feedback'
                ? 'New Force4Good beta feedback'
                : 'New Force4Good contact enquiry',
            replyTo: [
                new Address($this->enquiry->email, $this->enquiry->name),
            ],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.contact-enquiry-received',
        );
    }
}
