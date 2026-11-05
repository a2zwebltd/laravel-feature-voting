<?php

use A2ZWeb\FeatureVoting\Events\FeatureRequestPublished;
use A2ZWeb\FeatureVoting\Mail\FeatureRequestPublishedMail;
use A2ZWeb\FeatureVoting\Mail\NewFeatureRequestMail;
use A2ZWeb\FeatureVoting\Models\FeatureRequest;
use A2ZWeb\FeatureVoting\Services\FeatureVotingService;
use A2ZWeb\FeatureVoting\Tests\User;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

beforeEach(function () {
    Route::middlewareGroup('web', []);
    Route::get('/login', fn () => 'login')->name('login');
    config()->set('feature-voting.moderation.enabled', true);

    $this->author = User::create(['name' => 'Author', 'email' => 'author@example.com', 'password' => 'x']);
    $this->other = User::create(['name' => 'Other', 'email' => 'other@example.com', 'password' => 'x']);
    $this->admin = User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'x']);
    Gate::define('manage-feature-requests', fn (User $user) => $user->is($this->admin));
});

it('holds a new request for approval', function () {
    $request = app(FeatureVotingService::class)->submit($this->author, 'Client X merger checklist', 'Confidential detail');

    expect($request->fresh()->published_at)->toBeNull()
        ->and($request->isPendingApproval())->toBeTrue();
});

it('shows a pending request to its author only, marked as waiting for approval', function () {
    $pending = FeatureRequest::factory()->pending()->create(['user_id' => $this->author->id, 'title' => 'Secret merger idea']);
    FeatureRequest::factory()->published()->create(['title' => 'Public idea']);

    $this->actingAs($this->author)->get('/feature-requests')
        ->assertOk()
        ->assertSee('Secret merger idea')
        ->assertSee('Waiting for approval — only you can see it');

    $this->actingAs($this->author)->get("/feature-requests/{$pending->slug}")
        ->assertOk()
        ->assertSee('Waiting for approval — only you can see it');

    $this->actingAs($this->other)->get('/feature-requests')
        ->assertOk()
        ->assertSee('Public idea')
        ->assertDontSee('Secret merger idea');

    $this->actingAs($this->other)->get("/feature-requests/{$pending->slug}")->assertNotFound();
});

it('shows pending requests to admins with an approve action', function () {
    $pending = FeatureRequest::factory()->pending()->create(['user_id' => $this->author->id, 'title' => 'Secret merger idea']);

    $this->actingAs($this->admin)->get('/feature-requests')
        ->assertOk()
        ->assertSee('Secret merger idea')
        ->assertSee(route('feature-voting.admin.publish', $pending), false);

    $this->actingAs($this->admin)->get("/feature-requests/{$pending->slug}")
        ->assertOk()
        ->assertSee('Approve')
        ->assertSee(route('feature-voting.admin.destroy', $pending), false);
});

it('lets an admin publish a request, which emails the submitter', function () {
    Mail::fake();
    $pending = FeatureRequest::factory()->pending()->create(['user_id' => $this->author->id]);

    $this->actingAs($this->admin)
        ->post("/feature-requests/{$pending->slug}/admin/publish")
        ->assertRedirect();

    expect($pending->fresh()->published_at)->not->toBeNull();
    Mail::assertQueued(FeatureRequestPublishedMail::class, fn ($mail) => $mail->hasTo($this->author->email));

    $this->actingAs($this->other)->get("/feature-requests/{$pending->slug}")->assertOk();
});

it('fires FeatureRequestPublished only when the request was pending', function () {
    Event::fake([FeatureRequestPublished::class]);
    $pending = FeatureRequest::factory()->pending()->create(['user_id' => $this->author->id]);
    $service = app(FeatureVotingService::class);

    $service->publish($pending);
    $service->publish($pending);

    Event::assertDispatchedTimes(FeatureRequestPublished::class, 1);
});

it('skips the submitter mail when notify_submitter_on_publish is off', function () {
    Mail::fake();
    config()->set('feature-voting.notifications.notify_submitter_on_publish', false);
    $pending = FeatureRequest::factory()->pending()->create(['user_id' => $this->author->id]);

    app(FeatureVotingService::class)->publish($pending);

    Mail::assertNotQueued(FeatureRequestPublishedMail::class);
});

it('forbids non-admins from publishing', function () {
    $pending = FeatureRequest::factory()->pending()->create(['user_id' => $this->author->id]);

    $this->actingAs($this->author)
        ->post("/feature-requests/{$pending->slug}/admin/publish")
        ->assertForbidden();

    expect($pending->fresh()->published_at)->toBeNull();
});

it('blocks votes and comments on a pending request for everyone but admins', function () {
    $pending = FeatureRequest::factory()->pending()->create(['user_id' => $this->author->id]);

    $this->actingAs($this->author)->post("/feature-requests/{$pending->slug}/vote")->assertForbidden();
    $this->actingAs($this->author)->post("/feature-requests/{$pending->slug}/comments", ['body' => 'Hi'])->assertForbidden();
    $this->actingAs($this->other)->post("/feature-requests/{$pending->slug}/vote")->assertNotFound();
    $this->actingAs($this->other)->post("/feature-requests/{$pending->slug}/comments", ['body' => 'Hi'])->assertNotFound();

    expect($pending->fresh())->votes_count->toBe(0)->comments_count->toBe(0);

    $this->actingAs($this->admin)->post("/feature-requests/{$pending->slug}/vote")->assertRedirect();
    expect($pending->fresh()->votes_count)->toBe(1);
});

it('tells the admin that a new request awaits approval', function () {
    Mail::fake();

    app(FeatureVotingService::class)->submit($this->author, 'Dark mode', 'Please add one');

    Mail::assertQueued(NewFeatureRequestMail::class, function (NewFeatureRequestMail $mail) {
        return $mail->hasTo('admin@example.com')
            && $mail->awaitingApproval
            && $mail->hasSubject('New feature request awaiting approval: Dark mode');
    });
});

it('tells the author after submitting that the request waits for approval', function () {
    $this->actingAs($this->author)
        ->post('/feature-requests', ['title' => 'Please add dark mode', 'description' => 'Because it saves the eyes.'])
        ->assertRedirect()
        ->assertSessionHas('status', fn (string $status) => str_contains($status, 'waiting for approval'));
});

it('refuses to create requests when moderation is on but the column is missing', function () {
    Schema::table('feature_requests', fn ($table) => $table->dropColumn('published_at'));

    app(FeatureVotingService::class)->submit($this->author, 'Dark mode', 'Please add one');
})->throws(LogicException::class, 'feature-voting-moderation-migration');

it('renders the approval mails', function () {
    $pending = FeatureRequest::factory()->pending()->create(['user_id' => $this->author->id, 'title' => 'Dark mode']);

    expect((new NewFeatureRequestMail($pending))->render())
        ->toContain('New feature request awaiting approval')
        ->toContain('Review and approve')
        ->toContain(route('feature-voting.show', $pending));

    expect((new FeatureRequestPublishedMail($pending))->render())
        ->toContain('Dark mode</strong> has been approved')
        ->toContain('View request');
});
