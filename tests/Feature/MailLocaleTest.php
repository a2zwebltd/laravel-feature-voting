<?php

use A2ZWeb\FeatureVoting\Enums\FeatureRequestStatus;
use A2ZWeb\FeatureVoting\Mail\FeatureRequestPublishedMail;
use A2ZWeb\FeatureVoting\Mail\FeatureRequestStatusChangedMail;
use A2ZWeb\FeatureVoting\Mail\NewFeatureRequestMail;
use A2ZWeb\FeatureVoting\Models\FeatureRequest;
use A2ZWeb\FeatureVoting\Services\FeatureVotingService;
use A2ZWeb\FeatureVoting\Tests\LocalizedUser;
use A2ZWeb\FeatureVoting\Tests\User;
use Illuminate\Support\Facades\Mail;

beforeEach(function () {
    config()->set('feature-voting.user_model', LocalizedUser::class);
    app('translator')->addJsonPath(dirname(__DIR__).'/fixtures/lang');

    $this->submitter = LocalizedUser::create(['name' => 'Anna', 'email' => 'anna@example.com', 'password' => 'x']);
    $this->admin = User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'x']);
});

it('sends the status mail in the submitter\'s preferred locale', function () {
    Mail::fake();
    $request = FeatureRequest::factory()->create(['user_id' => $this->submitter->id]);

    app(FeatureVotingService::class)->updateStatus($this->admin, $request, FeatureRequestStatus::Planned);

    Mail::assertQueued(FeatureRequestStatusChangedMail::class, function (FeatureRequestStatusChangedMail $mail) {
        return $mail->hasTo('anna@example.com') && $mail->locale === 'pl';
    });

    $mail = new FeatureRequestStatusChangedMail($request, FeatureRequestStatus::UnderReview, FeatureRequestStatus::Planned);
    $mail->locale('pl')->assertHasSubject('Twoja propozycja ma teraz status: Zaplanowane');
});

it('sends the publish mail in the submitter\'s preferred locale', function () {
    Mail::fake();
    config()->set('feature-voting.moderation.enabled', true);
    $request = FeatureRequest::factory()->pending()->create(['user_id' => $this->submitter->id, 'title' => 'Eksport']);

    app(FeatureVotingService::class)->publish($request);

    Mail::assertQueued(FeatureRequestPublishedMail::class, fn ($mail) => $mail->locale === 'pl');

    (new FeatureRequestPublishedMail($request))->locale('pl')
        ->assertHasSubject('Twoja propozycja jest już publiczna: Eksport');
});

it('keeps the admin mail to a plain address in the app locale', function () {
    Mail::fake();

    app(FeatureVotingService::class)->submit($this->submitter, 'Dark mode', 'Please add one');

    Mail::assertQueued(NewFeatureRequestMail::class, fn ($mail) => $mail->hasTo('admin@example.com') && $mail->locale === null);
});

it('translates status labels and vote counts through the host json', function () {
    app()->setLocale('pl');

    expect(FeatureRequestStatus::Planned->label())->toBe('Zaplanowane')
        ->and(trans_choice(':count vote|:count votes', 5))->toBe('5 głosów');

    app()->setLocale('en');

    expect(FeatureRequestStatus::Planned->label())->toBe('Planned')
        ->and(trans_choice(':count vote|:count votes', 1))->toBe('1 vote')
        ->and(trans_choice(':count vote|:count votes', 2))->toBe('2 votes');
});
