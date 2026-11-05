<?php

use A2ZWeb\FeatureVoting\Services\FeatureVotingService;
use A2ZWeb\FeatureVoting\Tests\User;
use Illuminate\Support\Facades\Gate;

it('recognises admin via registered gate', function () {
    Gate::define('manage-feature-requests', fn (User $user) => $user->email === 'admin@example.com');

    $admin = User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'x']);
    $normal = User::create(['name' => 'N', 'email' => 'n@example.com', 'password' => 'x']);

    $service = app(FeatureVotingService::class);

    expect($service->isAdmin($admin))->toBeTrue();
    expect($service->isAdmin($normal))->toBeFalse();
});

it('never grants admin rights from admin_email when no gate is defined', function () {
    config()->set('feature-voting.admin_email', 'admin@example.com');

    $user = User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'x']);

    expect(app(FeatureVotingService::class)->isAdmin($user))->toBeFalse();
});

it('does not let admin_email override a gate that denies', function () {
    config()->set('feature-voting.admin_email', 'admin@example.com');
    Gate::define('manage-feature-requests', fn (User $user) => false);

    $user = User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'x']);

    expect(app(FeatureVotingService::class)->isAdmin($user))->toBeFalse();
});
