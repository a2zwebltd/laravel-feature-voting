<?php

namespace A2ZWeb\FeatureVoting\Listeners;

use A2ZWeb\FeatureVoting\Events\FeatureRequestStatusChanged;
use A2ZWeb\FeatureVoting\Mail\FeatureRequestStatusChangedMail;
use Illuminate\Support\Facades\Mail;

class NotifySubmitterOfStatusChange
{
    public function handle(FeatureRequestStatusChanged $event): void
    {
        if (! config('feature-voting.notifications.notify_submitter_on_status_change', true)) {
            return;
        }

        $submitter = $event->featureRequest->user;

        if (! $submitter || ! isset($submitter->email) || ! $submitter->email) {
            return;
        }

        $mail = new FeatureRequestStatusChangedMail(
            $event->featureRequest,
            $event->previousStatus,
            $event->currentStatus,
        );

        if ($queue = config('feature-voting.queue')) {
            $mail->onQueue($queue);
        }

        // The model, not its address: Mail honours HasLocalePreference on it.
        Mail::to($submitter)->send($mail);
    }
}
