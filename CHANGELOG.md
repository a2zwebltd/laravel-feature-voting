# Changelog

All notable changes to `a2zwebltd/laravel-feature-voting` will be documented in this file.

## [1.0.0] - Initial release

### Added
- Engine: `FeatureRequest`, `FeatureRequestVote`, `FeatureRequestComment` models + migrations.
- One-vote-per-user enforced at the database level (unique index).
- Status workflow: `under_review`, `planned`, `in_progress`, `completed`, `declined` (backed enum).
- `FeatureVotingService` as the single public engine entry point.
- Events: `FeatureRequestCreated`, `FeatureRequestVoted`, `FeatureRequestCommented`, `FeatureRequestStatusChanged`.
- Listeners: admin notification on new request, submitter notification on status change.
- Pluggable admin role via a named Gate (default `manage-feature-requests`), with optional `admin_email` fallback.
- HTTP + Blade layer: controllers, routes (opt-in via config), Tailwind-styled views, publishable templates.
- Class-based Blade components: `board`, `request-card`, `vote-button`, `status-badge`, `submit-form`, `comments`, `admin-panel`.
- Optional Livewire layer (auto-registered only when `livewire/livewire` is installed): `Board`, `RequestShow`, `VoteButton`.
- Auto-discovered service provider.
- Publishable config, migrations, views, and mail templates.
