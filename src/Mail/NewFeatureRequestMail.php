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

    /**
     * Whether the request waited for approval when it was submitted (moderation on).
     */
    public bool $awaitingApproval;

    public function __construct(public FeatureRequest $featureRequest, ?bool $awaitingApproval = null)
    {
        $this->awaitingApproval = $awaitingApproval ?? $featureRequest->isPendingApproval();
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->awaitingApproval
                ? __('New feature request awaiting approval: :title', ['title' => $this->featureRequest->title])
                : __('New feature request: :title', ['title' => $this->featureRequest->title]),
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'feature-voting::mail.new-request',
            with: [
                'featureRequest' => $this->featureRequest,
                'awaitingApproval' => $this->awaitingApproval,
            ],
        );
    }
}
