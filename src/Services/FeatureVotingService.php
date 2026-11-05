<?php

namespace A2ZWeb\FeatureVoting\Services;

use A2ZWeb\FeatureVoting\Enums\FeatureRequestStatus;
use A2ZWeb\FeatureVoting\Events\FeatureRequestCommented;
use A2ZWeb\FeatureVoting\Events\FeatureRequestCreated;
use A2ZWeb\FeatureVoting\Events\FeatureRequestPublished;
use A2ZWeb\FeatureVoting\Events\FeatureRequestStatusChanged;
use A2ZWeb\FeatureVoting\Events\FeatureRequestVoted;
use A2ZWeb\FeatureVoting\Models\FeatureRequest;
use A2ZWeb\FeatureVoting\Models\FeatureRequestComment;
use A2ZWeb\FeatureVoting\Models\FeatureRequestVote;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class FeatureVotingService
{
    public function submit(Authenticatable $user, string $title, string $description, array $metadata = []): FeatureRequest
    {
        $request = FeatureRequest::create([
            'user_id' => $user->getAuthIdentifier(),
            'title' => $title,
            'description' => $description,
            'metadata' => $metadata ?: null,
        ]);

        FeatureRequestCreated::dispatch($request);

        return $request;
    }

    /**
     * Toggle a user's vote on a feature request.
     *
     * Returns true if the vote was added, false if it was removed.
     */
    public function toggleVote(Authenticatable $user, FeatureRequest $request): bool
    {
        return DB::transaction(function () use ($user, $request) {
            $existing = FeatureRequestVote::query()
                ->where('feature_request_id', $request->id)
                ->where('user_id', $user->getAuthIdentifier())
                ->lockForUpdate()
                ->first();

            if ($existing) {
                $existing->delete();
                $request->decrement('votes_count');
                FeatureRequestVoted::dispatch($request->fresh(), $user, false);

                return false;
            }

            FeatureRequestVote::create([
                'feature_request_id' => $request->id,
                'user_id' => $user->getAuthIdentifier(),
            ]);
            $request->increment('votes_count');
            FeatureRequestVoted::dispatch($request->fresh(), $user, true);

            return true;
        });
    }

    public function userHasVoted(Authenticatable $user, FeatureRequest $request): bool
    {
        return FeatureRequestVote::query()
            ->where('feature_request_id', $request->id)
            ->where('user_id', $user->getAuthIdentifier())
            ->exists();
    }

    public function comment(Authenticatable $user, FeatureRequest $request, string $body): FeatureRequestComment
    {
        $isAdmin = $this->isAdmin($user);

        $comment = FeatureRequestComment::create([
            'feature_request_id' => $request->id,
            'user_id' => $user->getAuthIdentifier(),
            'body' => $body,
            'is_admin_response' => $isAdmin,
        ]);

        $request->increment('comments_count');

        FeatureRequestCommented::dispatch($comment);

        return $comment;
    }

    public function updateStatus(
        Authenticatable $admin,
        FeatureRequest $request,
        FeatureRequestStatus $status,
        ?string $response = null,
    ): void {
        $previous = $request->status;

        $request->fill([
            'status' => $status,
        ]);

        if ($response !== null) {
            $request->admin_response = $response;
            $request->admin_responded_at = now();
        }

        $request->save();

        if ($previous !== $status) {
            FeatureRequestStatusChanged::dispatch($request->fresh(), $previous, $status);
        }
    }

    /**
     * Approve a request held for moderation and make it public. Fires
     * FeatureRequestPublished (which emails the submitter) only when the
     * request was not public yet. Does not authorize: check
     * `$user->can('publish', $request)` first.
     */
    public function publish(FeatureRequest $request): FeatureRequest
    {
        if ($request->published_at !== null) {
            return $request;
        }

        $request->published_at = now();
        $request->save();

        FeatureRequestPublished::dispatch($request);

        return $request;
    }

    /**
     * Admin rights come only from the host's Gate. `admin_email` is a notification
     * address, never an identity: matching it would make any account that gets that
     * address verified (social login, email change) a moderator.
     */
    public function isAdmin(Authenticatable $user): bool
    {
        $gate = config('feature-voting.admin_gate', 'manage-feature-requests');

        return Gate::has($gate) && Gate::forUser($user)->allows($gate);
    }
}
