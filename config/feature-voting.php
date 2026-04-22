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
    | HTTP Routes
    |--------------------------------------------------------------------------
    |
    | Set `enabled` to false to skip route registration and wire your own.
    */
    'routes' => [
        'enabled' => env('FEATURE_VOTING_ROUTES', true),
        'prefix' => 'feature-requests',
        'name_prefix' => 'feature-voting.',
        'middleware' => ['web', 'auth'],
        'admin_middleware' => ['web', 'auth'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Views
    |--------------------------------------------------------------------------
    |
    | The package's full-page views extend the layout defined here and yield
    | into the named section. Point this at your own layout for seamless
    | integration (e.g. 'layouts.app' with section 'content', or a Livewire
    | layout component such as 'components.layouts.app' with slot 'slot').
    */
    'views' => [
        'layout' => 'feature-voting::layouts.default',
        'section' => 'content',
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
