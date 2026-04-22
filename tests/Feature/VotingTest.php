<?php

use A2ZWeb\FeatureVoting\Models\FeatureRequest;
use A2ZWeb\FeatureVoting\Models\FeatureRequestVote;
use A2ZWeb\FeatureVoting\Services\FeatureVotingService;
use A2ZWeb\FeatureVoting\Tests\User;
use Illuminate\Database\QueryException;

it('toggles a user vote', function () {
    $user = User::create(['name' => 'User', 'email' => 'u@example.com', 'password' => 'x']);
    $request = FeatureRequest::factory()->create(['user_id' => $user->id]);

    $service = app(FeatureVotingService::class);

    expect($service->toggleVote($user, $request))->toBeTrue();
    expect($request->fresh()->votes_count)->toBe(1);
    expect($service->userHasVoted($user, $request))->toBeTrue();

    expect($service->toggleVote($user, $request))->toBeFalse();
    expect($request->fresh()->votes_count)->toBe(0);
    expect($service->userHasVoted($user, $request))->toBeFalse();
});

it('enforces one vote per user at the database level', function () {
    $user = User::create(['name' => 'User', 'email' => 'u@example.com', 'password' => 'x']);
    $request = FeatureRequest::factory()->create(['user_id' => $user->id]);

    FeatureRequestVote::create(['feature_request_id' => $request->id, 'user_id' => $user->id]);

    expect(fn () => FeatureRequestVote::create(['feature_request_id' => $request->id, 'user_id' => $user->id]))
        ->toThrow(QueryException::class);
});

it('counts votes from multiple users', function () {
    $a = User::create(['name' => 'A', 'email' => 'a@example.com', 'password' => 'x']);
    $b = User::create(['name' => 'B', 'email' => 'b@example.com', 'password' => 'x']);
    $request = FeatureRequest::factory()->create(['user_id' => $a->id]);

    $service = app(FeatureVotingService::class);

    $service->toggleVote($a, $request);
    $service->toggleVote($b, $request);

    expect($request->fresh()->votes_count)->toBe(2);
});
