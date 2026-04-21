<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactFormMail extends Mailable
{
    use Queueable, SerializesModels;

    public array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function envelope(): Envelope
    {
        $subjectMap = [
            'general_inquiry' => 'General Inquiry',
            'technical_support' => 'Technical Support',
            'training_center_registration' => 'Training Center Registration',
            'partnership' => 'Partnership Opportunities',
            'feature_request' => 'Feature Request',
            'research_collaboration' => 'Research Collaboration',
            'other' => 'Other',
        ];

        $subject = $subjectMap[$this->data['subject']] ?? $this->data['subject'];

        return new Envelope(
            subject: "CombatPro Contact: {$subject}",
            replyTo: [$this->data['email']],
        );
    }

    public function content(): Content
    {
        return new Content(
            html: 'emails.contact-form',
        );
    }
}
