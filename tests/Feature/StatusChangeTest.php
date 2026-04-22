<?php

use A2ZWeb\FeatureVoting\Enums\FeatureRequestStatus;
use A2ZWeb\FeatureVoting\Events\FeatureRequestStatusChanged;
use A2ZWeb\FeatureVoting\Mail\FeatureRequestStatusChangedMail;
use A2ZWeb\FeatureVoting\Models\FeatureRequest;
use A2ZWeb\FeatureVoting\Services\FeatureVotingService;
use A2ZWeb\FeatureVoting\Tests\User;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Mail;

beforeEach(function () {
    Gate::define('manage-feature-requests', fn (User $user) => $user->email === 'admin@example.com');
});

it('updates the status and dispatches an event', function () {
    Event::fake([FeatureRequestStatusChanged::class]);
    $admin = User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'x']);
    $request = FeatureRequest::factory()->create();

    app(FeatureVotingService::class)->updateStatus(
        $admin,
        $request,
        FeatureRequestStatus::Planned,
        'Coming in Q3',
    );

    Event::assertDispatched(FeatureRequestStatusChanged::class);
    $fresh = $request->fresh();
    expect($fresh->status)->toBe(FeatureRequestStatus::Planned)
        ->and($fresh->admin_response)->toBe('Coming in Q3')
        ->and($fresh->admin_responded_at)->not->toBeNull();
});

it('emails the submitter on status change', function () {
    Mail::fake();
    $submitter = User::create(['name' => 'Sub', 'email' => 'sub@example.com', 'password' => 'x']);
    $admin = User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'x']);
    $request = FeatureRequest::factory()->create(['user_id' => $submitter->id]);

    app(FeatureVotingService::class)->updateStatus($admin, $request, FeatureRequestStatus::Completed);

    Mail::assertQueued(FeatureRequestStatusChangedMail::class, function ($mail) use ($submitter) {
        return $mail->hasTo($submitter->email);
    });
});

it('does not dispatch an event if status does not change', function () {
    Event::fake([FeatureRequestStatusChanged::class]);
    $admin = User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'x']);
    $request = FeatureRequest::factory()->create(['status' => FeatureRequestStatus::Planned]);

    app(FeatureVotingService::class)->updateStatus($admin, $request, FeatureRequestStatus::Planned);

    Event::assertNotDispatched(FeatureRequestStatusChanged::class);
});
