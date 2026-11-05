# Changelog

All notable changes to `a2zwebltd/laravel-feature-voting` will be documented in this file.

## [1.3.0] - 2026-11-05

### Security
- `admin_email` no longer grants admin rights. `FeatureVotingService::isAdmin()` used to return true for any user whose email equalled `feature-voting.admin_email`, even when the host's Gate denied them, so an account that got that address verified (social login, email change) could moderate the board. Admin rights now come only from the `admin_gate` Gate; `admin_email` stays the new-request notification recipient.

### Upgrade notes
- Define the `manage-feature-requests` Gate (or your `admin_gate`) if you relied on `admin_email` alone; without it nobody is an admin.

## [1.2.0] - 2026-09-28

### Added
- Moderation, off by default (`moderation.enabled`, env `FEATURE_VOTING_MODERATION`). When on, a new request stays private (`published_at = null`) until an admin approves it: the author sees it marked "Waiting for approval — only you can see it", other users get a 404, admins see everything with an Approve button, and only admins can vote or comment on it.
- `FeatureVotingService::publish(FeatureRequest $request)`, the `FeatureRequestPublished` event, the `admin.publish` route (`POST {slug}/admin/publish`, behind `admin_middleware`) and the `publish` policy ability.
- Submitter email on approval (`FeatureRequestPublishedMail`), toggled by `notifications.notify_submitter_on_publish` (default `true`).
- The admin mail for a new request says it awaits approval when moderation is on, and links to the request.
- `published_at` column: in the create migration for fresh installs, plus a separate idempotent migration for existing installs, published with `--tag=feature-voting-moderation-migration`. It backfills `published_at = created_at`.
- `FeatureRequest` helpers: `isPublished()`, `isPendingApproval()`, `isVisibleTo()`, `isOwnedBy()`, scopes `published()` and `visibleTo($user)`. Factory states `published()` and `pending()`.
- A Delete request button in the admin panel (the route already existed).

### Changed
- Every user-facing string (views, flash messages, status labels, mail subjects and bodies) goes through `__()`; counts use `trans_choice()`. Hosts translate through `lang/*.json`. No lang files are shipped.
- Mails to submitters are sent to the user model, so `HasLocalePreference` picks their language.
- Vote and comment controls are hidden when the policy denies them.

### Upgrading
- Hosts that published the migration before v1.2: publish `feature-voting-moderation-migration` and migrate before turning moderation on. With moderation off the package never reads `published_at`, so nothing breaks until then.
- Published `index`/`show`/component views keep their old English strings and miss the moderation markers; re-copy them from the package.

## [1.1.0] - 2026-09-24

### Added
- `views.component` config: render the full pages inside a Blade component layout (`{{ $slot }}`), next to the existing `@extends` layout/section option.
- Laravel Boost resources: a short guideline and the `feature-voting-integration` skill.

### Fixed
- `routes.admin_middleware` now applies to the admin-only routes (`admin.update`, `admin.destroy`), on top of `routes.middleware`. It was ignored before. The default is now `[]`; published configs that repeat the group middleware keep working (duplicates are dropped).
- The config comment no longer suggests a component layout with section `slot`, which `@extends` could never fill.

### Docs
- Publish the migration once: each publish writes a new timestamped copy.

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
