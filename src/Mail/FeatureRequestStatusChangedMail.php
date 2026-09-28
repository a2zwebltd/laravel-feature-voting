<?php

namespace A2ZWeb\FeatureVoting\Mail;

use A2ZWeb\FeatureVoting\Enums\FeatureRequestStatus;
use A2ZWeb\FeatureVoting\Models\FeatureRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class FeatureRequestStatusChangedMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public FeatureRequest $featureRequest,
        public FeatureRequestStatus $previousStatus,
        public FeatureRequestStatus $currentStatus,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: __('Your feature request is now :status', ['status' => $this->currentStatus->label()]),
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'feature-voting::mail.status-changed',
            with: [
                'featureRequest' => $this->featureRequest,
                'previousStatus' => $this->previousStatus,
                'currentStatus' => $this->currentStatus,
            ],
        );
    }
}
