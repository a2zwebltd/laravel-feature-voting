<?php

namespace A2ZWeb\FeatureVoting\Mail;

use A2ZWeb\FeatureVoting\Models\FeatureRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewFeatureRequestMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public FeatureRequest $featureRequest) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New feature request: '.$this->featureRequest->title,
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'feature-voting::mail.new-request',
            with: [
                'featureRequest' => $this->featureRequest,
            ],
        );
    }
}
