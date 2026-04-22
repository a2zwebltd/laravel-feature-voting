<?php

namespace A2ZWeb\FeatureVoting\Listeners;

use A2ZWeb\FeatureVoting\Events\FeatureRequestCreated;
use A2ZWeb\FeatureVoting\Mail\NewFeatureRequestMail;
use Illuminate\Support\Facades\Mail;

class NotifyAdminOfNewRequest
{
    public function handle(FeatureRequestCreated $event): void
    {
        if (! config('feature-voting.notifications.notify_admin_on_new_request', true)) {
            return;
        }

        $adminEmail = config('feature-voting.admin_email');

        if (! $adminEmail) {
            return;
        }

        $mail = new NewFeatureRequestMail($event->featureRequest);

        if ($queue = config('feature-voting.queue')) {
            $mail->onQueue($queue);
        }

        Mail::to($adminEmail)->send($mail);
    }
}
