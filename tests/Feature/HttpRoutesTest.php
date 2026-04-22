<?php

use A2ZWeb\FeatureVoting\Enums\FeatureRequestStatus;
use A2ZWeb\FeatureVoting\Models\FeatureRequest;
use A2ZWeb\FeatureVoting\Tests\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;

beforeEach(function () {
    Route::middlewareGroup('web', []);
    Route::get('/login', fn () => 'login')->name('login');
});

it('requires auth to visit the board', function () {
    $this->get('/feature-requests')->assertRedirect('/login');
});

it('renders the board for an authenticated user', function () {
    $user = User::create(['name' => 'User', 'email' => 'u@example.com', 'password' => 'x']);
    FeatureRequest::factory()->create(['title' => 'Hello world']);

    $this->actingAs($user)
        ->get('/feature-requests')
        ->assertOk()
        ->assertSee('Hello world');
});

it('submits a request via HTTP', function () {
    $user = User::create(['name' => 'User', 'email' => 'u@example.com', 'password' => 'x']);

    $response = $this->actingAs($user)->post('/feature-requests', [
        'title' => 'Please add dark mode',
        'description' => 'Because it saves the eyes at night.',
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('feature_requests', [
        'title' => 'Please add dark mode',
        'user_id' => $user->id,
    ]);
});

it('rejects non-admin trying to update status', function () {
    $user = User::create(['name' => 'User', 'email' => 'u@example.com', 'password' => 'x']);
    $request = FeatureRequest::factory()->create();

    $this->actingAs($user)
        ->patch("/feature-requests/{$request->slug}/admin", [
            'status' => FeatureRequestStatus::Completed->value,
        ])
        ->assertForbidden();
});

it('allows admin to update status', function () {
    Gate::define('manage-feature-requests', fn (User $user) => $user->email === 'admin@example.com');

    $admin = User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'x']);
    $request = FeatureRequest::factory()->create();

    $this->actingAs($admin)
        ->patch("/feature-requests/{$request->slug}/admin", [
            'status' => FeatureRequestStatus::Completed->value,
            'admin_response' => 'Shipped in v1.2',
        ])
        ->assertRedirect();

    expect($request->fresh()->status)->toBe(FeatureRequestStatus::Completed);
});
