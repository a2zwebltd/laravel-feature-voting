<?php

use A2ZWeb\FeatureVoting\Livewire\Board;
use A2ZWeb\FeatureVoting\Livewire\RequestShow;
use A2ZWeb\FeatureVoting\Livewire\VoteButton;
use A2ZWeb\FeatureVoting\Models\FeatureRequest;
use A2ZWeb\FeatureVoting\Tests\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Livewire\Livewire;

beforeEach(function () {
    Route::middlewareGroup('web', []);
    config()->set('feature-voting.moderation.enabled', true);

    $this->author = User::create(['name' => 'Author', 'email' => 'author@example.com', 'password' => 'x']);
    $this->other = User::create(['name' => 'Other', 'email' => 'other@example.com', 'password' => 'x']);
    $this->admin = User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'x']);
    Gate::define('manage-feature-requests', fn (User $user) => $user->is($this->admin));
    $this->pending = FeatureRequest::factory()->pending()->create(['user_id' => $this->author->id, 'title' => 'Secret merger idea']);
});

it('lists a pending request for its author and admins only', function () {
    Livewire::actingAs($this->author)->test(Board::class)
        ->assertSee('Secret merger idea')
        ->assertSee('Waiting for approval — only you can see it');

    Livewire::actingAs($this->other)->test(Board::class)->assertDontSee('Secret merger idea');

    Livewire::actingAs($this->admin)->test(Board::class)->assertSee('Secret merger idea');
});

it('blocks the vote button on a pending request', function () {
    Livewire::actingAs($this->author)->test(VoteButton::class, ['request' => $this->pending])
        ->assertSet('canVote', false)
        ->call('toggle')
        ->assertForbidden();

    expect($this->pending->fresh()->votes_count)->toBe(0);
});

it('hides a pending request page from other users and lets an admin approve it', function () {
    Livewire::actingAs($this->other)->test(RequestShow::class, ['request' => $this->pending])->assertNotFound();

    Livewire::actingAs($this->admin)->test(RequestShow::class, ['request' => $this->pending])
        ->assertSee('Approve')
        ->call('publish');

    expect($this->pending->fresh()->published_at)->not->toBeNull();
});
