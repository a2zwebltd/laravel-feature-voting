<?php

namespace A2ZWeb\FeatureVoting;

use A2ZWeb\FeatureVoting\Events\FeatureRequestCreated;
use A2ZWeb\FeatureVoting\Events\FeatureRequestPublished;
use A2ZWeb\FeatureVoting\Events\FeatureRequestStatusChanged;
use A2ZWeb\FeatureVoting\Listeners\NotifyAdminOfNewRequest;
use A2ZWeb\FeatureVoting\Listeners\NotifySubmitterOfPublish;
use A2ZWeb\FeatureVoting\Listeners\NotifySubmitterOfStatusChange;
use A2ZWeb\FeatureVoting\Livewire\Board;
use A2ZWeb\FeatureVoting\Livewire\RequestShow;
use A2ZWeb\FeatureVoting\Livewire\VoteButton;
use A2ZWeb\FeatureVoting\Models\FeatureRequest;
use A2ZWeb\FeatureVoting\Policies\FeatureRequestPolicy;
use A2ZWeb\FeatureVoting\Services\FeatureVotingService;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider as BaseServiceProvider;
use Livewire\Livewire;

class ServiceProvider extends BaseServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/feature-voting.php', 'feature-voting');

        $this->app->singleton(FeatureVotingService::class);
    }

    public function boot(): void
    {
        $this->registerPublishing();
        $this->registerViews();
        $this->registerBladeComponents();
        $this->registerPolicies();
        $this->registerListeners();
        $this->registerRoutes();
        $this->registerLivewire();
        $this->registerCommands();
    }

    private function registerPublishing(): void
    {
        if (! $this->app->runningInConsole()) {
            return;
        }

        $this->publishes([
            __DIR__.'/../config/feature-voting.php' => config_path('feature-voting.php'),
        ], 'feature-voting-config');

        // Publish once: the target file gets the current timestamp, so publishing
        // again (or `vendor:publish --all`) creates a duplicate migration.
        $this->publishes([
            __DIR__.'/../database/migrations/2026_04_22_000000_create_feature_voting_tables.php.stub' => database_path('migrations/'.date('Y_m_d_His').'_create_feature_voting_tables.php'),
        ], 'feature-voting-migrations');

        // v1.2 moderation: adds `published_at` to tables created by the migration above
        // (and backfills it). Idempotent, so hosts on a fresh install may publish it too.
        // Stamped one second later so it always sorts after a create migration published
        // in the same run.
        $this->publishes([
            __DIR__.'/../database/migrations/2026_09_28_000000_add_published_at_to_feature_requests_table.php.stub' => database_path('migrations/'.date('Y_m_d_His', time() + 1).'_add_published_at_to_feature_requests_table.php'),
        ], 'feature-voting-moderation-migration');

        $this->publishes([
            __DIR__.'/../resources/views' => resource_path('views/vendor/feature-voting'),
        ], 'feature-voting-views');
    }

    private function registerViews(): void
    {
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'feature-voting');
    }

    private function registerBladeComponents(): void
    {
        Blade::componentNamespace('A2ZWeb\\FeatureVoting\\View\\Components', 'feature-voting');
    }

    private function registerPolicies(): void
    {
        Gate::policy(FeatureRequest::class, FeatureRequestPolicy::class);
    }

    private function registerListeners(): void
    {
        Event::listen(FeatureRequestCreated::class, NotifyAdminOfNewRequest::class);
        Event::listen(FeatureRequestStatusChanged::class, NotifySubmitterOfStatusChange::class);
        Event::listen(FeatureRequestPublished::class, NotifySubmitterOfPublish::class);
    }

    private function registerRoutes(): void
    {
        if (! config('feature-voting.routes.enabled', true)) {
            return;
        }

        $config = config('feature-voting.routes');

        Route::group([
            'prefix' => $config['prefix'] ?? 'feature-requests',
            'as' => $config['name_prefix'] ?? 'feature-voting.',
            'middleware' => $config['middleware'] ?? ['web', 'auth'],
        ], function (): void {
            $this->loadRoutesFrom(__DIR__.'/../routes/web.php');
        });
    }

    private function registerLivewire(): void
    {
        if (! config('feature-voting.livewire.register', true)) {
            return;
        }

        if (! class_exists(Livewire::class)) {
            return;
        }

        // Livewire's own service provider must be booted first (the `livewire` singleton).
        // Defer registration until after it boots so we don't fail in test containers where
        // Livewire's package is installed but its provider hasn't been loaded.
        $this->callAfterResolving('livewire', function ($livewire): void {
            $livewire->component('feature-voting.board', Board::class);
            $livewire->component('feature-voting.request-show', RequestShow::class);
            $livewire->component('feature-voting.vote-button', VoteButton::class);
        });
    }

    private function registerCommands(): void
    {
        if (! $this->app->runningInConsole()) {
            return;
        }
    }
}
