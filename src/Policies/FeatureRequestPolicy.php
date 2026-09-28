<?php

namespace A2ZWeb\FeatureVoting\Policies;

use A2ZWeb\FeatureVoting\Models\FeatureRequest;
use A2ZWeb\FeatureVoting\Services\FeatureVotingService;
use Illuminate\Contracts\Auth\Authenticatable;

class FeatureRequestPolicy
{
    public function __construct(private FeatureVotingService $service) {}

    public function viewAny(Authenticatable $user): bool
    {
        return true;
    }

    /**
     * With moderation on, a pending request is visible to its author and admins only.
     */
    public function view(Authenticatable $user, FeatureRequest $request): bool
    {
        return $request->isVisibleTo($user);
    }

    public function create(Authenticatable $user): bool
    {
        return true;
    }

    /**
     * Nobody but an admin votes on a request that is waiting for approval,
     * not even its author.
     */
    public function vote(Authenticatable $user, FeatureRequest $request): bool
    {
        return $request->isPublished() || $this->service->isAdmin($user);
    }

    public function comment(Authenticatable $user, FeatureRequest $request): bool
    {
        return $request->isPublished() || $this->service->isAdmin($user);
    }

    public function publish(Authenticatable $user, FeatureRequest $request): bool
    {
        return $this->service->isAdmin($user);
    }

    public function update(Authenticatable $user, FeatureRequest $request): bool
    {
        return $this->service->isAdmin($user);
    }

    public function delete(Authenticatable $user, FeatureRequest $request): bool
    {
        return $this->service->isAdmin($user);
    }

    public function changeStatus(Authenticatable $user, FeatureRequest $request): bool
    {
        return $this->service->isAdmin($user);
    }

    public function replyAsAdmin(Authenticatable $user, FeatureRequest $request): bool
    {
        return $this->service->isAdmin($user);
    }
}
