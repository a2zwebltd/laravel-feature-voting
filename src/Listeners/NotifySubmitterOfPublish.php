<?php

namespace A2ZWeb\FeatureVoting\Listeners;

use A2ZWeb\FeatureVoting\Events\FeatureRequestPublished;
use A2ZWeb\FeatureVoting\Mail\FeatureRequestPublishedMail;
use Illuminate\Support\Facades\Mail;

class NotifySubmitterOfPublish
{
    public function handle(FeatureRequestPublished $event): void
    {
        if (! config('feature-voting.notifications.notify_submitter_on_publish', true)) {
            return;
        }

        $submitter = $event->featureRequest->user;

        if (! $submitter || ! isset($submitter->email) || ! $submitter->email) {
            return;
        }

        $mail = new FeatureRequestPublishedMail($event->featureRequest);

        if ($queue = config('feature-voting.queue')) {
            $mail->onQueue($queue);
        }

        // The model, not its address: Mail honours HasLocalePreference on it.
        Mail::to($submitter)->send($mail);
    }
}
