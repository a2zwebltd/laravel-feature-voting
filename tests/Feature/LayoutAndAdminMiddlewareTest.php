<?php

use A2ZWeb\FeatureVoting\Enums\FeatureRequestStatus;
use A2ZWeb\FeatureVoting\Models\FeatureRequest;
use A2ZWeb\FeatureVoting\ServiceProvider;
use A2ZWeb\FeatureVoting\Tests\User;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\View\DynamicComponent;

beforeEach(function () {
    Route::middlewareGroup('web', []);
    Route::get('/login', fn () => 'login')->name('login');

    $this->user = User::create(['name' => 'User', 'email' => 'u@example.com', 'password' => 'x']);
});

function reloadFeatureVotingRoutes(): void
{
    (fn () => $this->registerRoutes())->call(app()->getProvider(ServiceProvider::class));

    app('router')->getRoutes()->refreshNameLookups();
}

/**
 * <x-dynamic-component> keeps its tag compiler in a static, built from the first app's
 * Blade compiler. A host registers its namespaces at boot in every app, so it never
 * notices; this test registers `layouts` mid-test, so it drops the stale compiler.
 */
function forgetDynamicComponentCompiler(): void
{
    (function (): void {
        static::$compiler = null;
        static::$componentClasses = [];
    })->bindTo(null, DynamicComponent::class)();
}

it('renders the pages inside an @extends layout by default', function () {
    $this->actingAs($this->user)
        ->get('/feature-requests')
        ->assertOk()
        ->assertSee('cdn.tailwindcss.com', false)
        ->assertDontSee('data-layout="fv-component"', false);
});

it('renders the pages inside a component layout when views.component is set', function () {
    Blade::anonymousComponentPath(__DIR__.'/../fixtures/components');
    config()->set('feature-voting.views.component', 'fv-test-layout');

    $request = FeatureRequest::factory()->create(['title' => 'Component layout works']);

    $this->actingAs($this->user)
        ->get('/feature-requests')
        ->assertOk()
        ->assertSee('<main data-layout="fv-component">', false)
        ->assertSee('Component layout works')
        ->assertDontSee('cdn.tailwindcss.com', false);

    $this->actingAs($this->user)
        ->get("/feature-requests/{$request->slug}")
        ->assertOk()
        ->assertSee('<main data-layout="fv-component">', false)
        ->assertSee('Component layout works');
});

it('renders the pages inside a namespaced anonymous component layout such as layouts::app', function () {
    Blade::anonymousComponentPath(__DIR__.'/../fixtures/layouts', 'layouts');
    forgetDynamicComponentCompiler();
    config()->set('feature-voting.views.component', 'layouts::app');

    $request = FeatureRequest::factory()->create(['title' => 'Namespaced layout works']);

    $this->actingAs($this->user)
        ->get('/feature-requests')
        ->assertOk()
        ->assertSee('<section data-layout="fv-namespaced">', false)
        ->assertSee('Namespaced layout works')
        ->assertDontSee('cdn.tailwindcss.com', false);

    $this->actingAs($this->user)
        ->get("/feature-requests/{$request->slug}")
        ->assertOk()
        ->assertSee('<section data-layout="fv-namespaced">', false);
});

it('applies admin_middleware to the admin-only routes only', function () {
    Route::aliasMiddleware('fv-block', fn () => response('blocked', 418));
    config()->set('feature-voting.routes.admin_middleware', ['fv-block']);
    reloadFeatureVotingRoutes();

    $request = FeatureRequest::factory()->create();

    $this->actingAs($this->user)
        ->patch("/feature-requests/{$request->slug}/admin", ['status' => FeatureRequestStatus::Planned->value])
        ->assertStatus(418);

    $this->actingAs($this->user)
        ->delete("/feature-requests/{$request->slug}")
        ->assertStatus(418);

    $this->actingAs($this->user)->get('/feature-requests')->assertOk();
    $this->actingAs($this->user)->post("/feature-requests/{$request->slug}/vote")->assertRedirect();
});

it('keeps admin routes working when admin_middleware repeats the group middleware', function () {
    Gate::define('manage-feature-requests', fn (User $user) => $user->email === 'admin@example.com');
    config()->set('feature-voting.routes.admin_middleware', ['web', 'auth']);
    reloadFeatureVotingRoutes();

    $admin = User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'x']);
    $request = FeatureRequest::factory()->create();

    expect(Route::getRoutes()->getByName('feature-voting.admin.update')->gatherMiddleware())
        ->toBe(['web', 'auth']);

    $this->actingAs($admin)
        ->patch("/feature-requests/{$request->slug}/admin", ['status' => FeatureRequestStatus::Planned->value])
        ->assertRedirect();

    expect($request->fresh()->status)->toBe(FeatureRequestStatus::Planned);
});
