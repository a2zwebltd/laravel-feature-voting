<?php

return [
    /*
    |--------------------------------------------------------------------------
    | User Model
    |--------------------------------------------------------------------------
    |
    | If null, the package resolves the model from your auth config:
    | config('auth.providers.'.config('auth.guards.web.provider').'.model').
    | Set explicitly if you need to override that.
    */
    'user_model' => null,

    /*
    |--------------------------------------------------------------------------
    | Admin Identification
    |--------------------------------------------------------------------------
    |
    | The package delegates the "is this user an admin?" decision to a Gate
    | the consumer app defines. If no Gate with this name is registered, the
    | optional `admin_email` fallback is used (matches user->email). If both
    | are absent, the package fails closed — nobody is an admin.
    */
    'admin_gate' => 'manage-feature-requests',
    'admin_email' => env('FEATURE_VOTING_ADMIN_EMAIL'),

    /*
    |--------------------------------------------------------------------------
    | Moderation
    |--------------------------------------------------------------------------
    |
    | When enabled, a new request stays private (published_at = null) until an
    | admin approves it. Until then only its author and the admins see it, and
    | nobody but an admin can vote on it or comment on it.
    |
    | Requires the `published_at` column: fresh installs get it from the main
    | migration; hosts that published it before v1.2 run once
    | `php artisan vendor:publish --tag=feature-voting-moderation-migration`.
    | With moderation off, the package never reads the column.
    */
    'moderation' => [
        'enabled' => env('FEATURE_VOTING_MODERATION', false),
    ],

    /*
    |--------------------------------------------------------------------------
    | HTTP Routes
    |--------------------------------------------------------------------------
    |
    | Set `enabled` to false to skip route registration and wire your own.
    |
    | `middleware` wraps every package route. `admin_middleware` is added on
    | top of it for the admin-only routes (PATCH {slug}/admin, POST
    | {slug}/admin/publish and DELETE {slug}), e.g. ['can:manage-feature-requests'] or your own 'admin'
    | alias. The policy still checks the admin Gate either way; duplicates
    | of `middleware` are ignored.
    */
    'routes' => [
        'enabled' => env('FEATURE_VOTING_ROUTES', true),
        'prefix' => 'feature-requests',
        'name_prefix' => 'feature-voting.',
        'middleware' => ['web', 'auth'],
        'admin_middleware' => [],
    ],

    /*
    |--------------------------------------------------------------------------
    | Views
    |--------------------------------------------------------------------------
    |
    | The full-page views (index, show) support two kinds of host layout:
    |
    | - A classic `@extends` layout: set `layout` to its view name (e.g.
    |   'layouts.app') and `section` to the name it `@yield`s (e.g. 'content').
    | - A Blade component layout that renders `{{ $slot }}`: set `component`
    |   to the component name as used after `x-` (e.g. 'layouts.app' for
    |   <x-layouts.app>). When `component` is set, `layout` and `section`
    |   are ignored.
    */
    'views' => [
        'layout' => 'feature-voting::layouts.default',
        'section' => 'content',
        'component' => null,
    ],

    /*
    |--------------------------------------------------------------------------
    | Livewire Components
    |--------------------------------------------------------------------------
    |
    | Auto-registered only when `livewire/livewire` is installed.
    */
    'livewire' => [
        'register' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Tables
    |--------------------------------------------------------------------------
    */
    'tables' => [
        'prefix' => '',
    ],

    /*
    |--------------------------------------------------------------------------
    | Notifications
    |--------------------------------------------------------------------------
    */
    'queue' => env('FEATURE_VOTING_QUEUE'),
    'notifications' => [
        'notify_admin_on_new_request' => true,
        'notify_submitter_on_status_change' => true,
        'notify_submitter_on_publish' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Pagination
    |--------------------------------------------------------------------------
    */
    'pagination' => [
        'per_page' => 15,
    ],
];
