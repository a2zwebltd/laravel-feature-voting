## Feature Voting (a2zwebltd/laravel-feature-voting)
- Write submissions, votes, comments, status changes and approvals only through `A2ZWeb\FeatureVoting\Services\FeatureVotingService` (`publish()` approves): `votes_count`/`comments_count` are denormalized and the package events fire there.
- Moderation is opt-in (`FEATURE_VOTING_MODERATION=true`). Hosts that published the migration before v1.2 must first run `php artisan vendor:publish --tag=feature-voting-moderation-migration` and migrate, or submissions throw a LogicException about the missing `published_at` column.
- With moderation on, query the board with `FeatureRequest::query()->visibleTo($user)` (or `->published()`), never a bare query: a pending request can hold a customer's confidential detail.
- Every string is English-keyed `__()`/`trans_choice()`; translate in the host's `lang/*.json`. Package mails go to the user model, so `HasLocalePreference` sets their language.
- Admin rights come only from the `manage-feature-requests` Gate (`admin_gate`); define it in the host or nobody can moderate. `admin_email` is only the new-request mail recipient.
- For integration details, use the `feature-voting-integration` skill.
