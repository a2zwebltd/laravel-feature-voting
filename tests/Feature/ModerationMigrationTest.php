<?php

use A2ZWeb\FeatureVoting\Models\FeatureRequest;
use A2ZWeb\FeatureVoting\Services\FeatureVotingService;
use A2ZWeb\FeatureVoting\Tests\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

function moderationStub(): object
{
    return require dirname(__DIR__, 2).'/database/migrations/2026_09_28_000000_add_published_at_to_feature_requests_table.php.stub';
}

/**
 * The table as the pre-1.2 migration created it.
 */
function dropPublishedAtColumn(): void
{
    Schema::table('feature_requests', fn ($table) => $table->dropColumn('published_at'));
}

beforeEach(function () {
    Route::middlewareGroup('web', []);
    Route::get('/login', fn () => 'login')->name('login');

    $this->user = User::create(['name' => 'User', 'email' => 'u@example.com', 'password' => 'x']);
});

it('ships the column in the create migration for fresh installs', function () {
    expect(Schema::hasColumn('feature_requests', 'published_at'))->toBeTrue();
});

it('publishes new requests at once while moderation is off', function () {
    $request = app(FeatureVotingService::class)->submit($this->user, 'Dark mode', 'Please add one');

    expect($request->fresh()->published_at)->not->toBeNull()
        ->and($request->isPublished())->toBeTrue();
});

it('keeps working with moderation off on a table without the column', function () {
    dropPublishedAtColumn();

    $request = app(FeatureVotingService::class)->submit($this->user, 'Legacy host idea', 'Still works');

    $this->actingAs($this->user)->get('/feature-requests')->assertOk()->assertSee('Legacy host idea');
    $this->actingAs($this->user)->get("/feature-requests/{$request->slug}")->assertOk();
    $this->actingAs($this->user)->post("/feature-requests/{$request->slug}/vote")->assertRedirect();
    $this->actingAs($this->user)->post("/feature-requests/{$request->slug}/comments", ['body' => 'Nice'])->assertRedirect();

    expect($request->fresh())->votes_count->toBe(1)->comments_count->toBe(1);
});

it('adds the column to an old table and publishes every existing request', function () {
    dropPublishedAtColumn();
    $old = FeatureRequest::factory()->create(['title' => 'Old idea']);

    moderationStub()->up();

    expect(Schema::hasColumn('feature_requests', 'published_at'))->toBeTrue()
        ->and($old->fresh()->published_at?->toDateTimeString())->toBe($old->created_at->toDateTimeString());

    config()->set('feature-voting.moderation.enabled', true);
    $other = User::create(['name' => 'Other', 'email' => 'o@example.com', 'password' => 'x']);

    $this->actingAs($other)->get('/feature-requests')->assertSee('Old idea');
});

it('does nothing when the column already exists, so pending requests stay pending', function () {
    config()->set('feature-voting.moderation.enabled', true);
    $pending = FeatureRequest::factory()->pending()->create();

    moderationStub()->up();
    moderationStub()->up();

    expect($pending->fresh()->published_at)->toBeNull()
        ->and(DB::table('feature_requests')->count())->toBe(1);
});
