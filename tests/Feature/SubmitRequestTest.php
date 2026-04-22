<?php

use A2ZWeb\FeatureVoting\Enums\FeatureRequestStatus;
use A2ZWeb\FeatureVoting\Events\FeatureRequestCreated;
use A2ZWeb\FeatureVoting\Mail\NewFeatureRequestMail;
use A2ZWeb\FeatureVoting\Models\FeatureRequest;
use A2ZWeb\FeatureVoting\Services\FeatureVotingService;
use A2ZWeb\FeatureVoting\Tests\User;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;

it('submits a feature request via the service', function () {
    $user = User::create(['name' => 'User', 'email' => 'u@example.com', 'password' => 'x']);

    $request = app(FeatureVotingService::class)->submit($user, 'Add Slack export', 'Would love this');

    expect($request)->toBeInstanceOf(FeatureRequest::class)
        ->and($request->title)->toBe('Add Slack export')
        ->and($request->slug)->toBe('add-slack-export')
        ->and($request->status)->toBe(FeatureRequestStatus::UnderReview)
        ->and($request->votes_count)->toBe(0);
});

it('dispatches an event and emails the admin when a request is created', function () {
    Event::fake([FeatureRequestCreated::class]);
    $user = User::create(['name' => 'User', 'email' => 'u@example.com', 'password' => 'x']);

    app(FeatureVotingService::class)->submit($user, 'Dark mode', 'Please add one');

    Event::assertDispatched(FeatureRequestCreated::class);
});

it('sends an email to admin through the listener', function () {
    Mail::fake();
    $user = User::create(['name' => 'User', 'email' => 'u@example.com', 'password' => 'x']);

    app(FeatureVotingService::class)->submit($user, 'Dark mode', 'Please add one');

    Mail::assertQueued(NewFeatureRequestMail::class);
});

it('generates unique slugs for duplicate titles', function () {
    $user = User::create(['name' => 'User', 'email' => 'u@example.com', 'password' => 'x']);
    $service = app(FeatureVotingService::class);

    $first = $service->submit($user, 'Same title', 'first');
    $second = $service->submit($user, 'Same title', 'second');

    expect($first->slug)->toBe('same-title')
        ->and($second->slug)->toBe('same-title-2');
});
