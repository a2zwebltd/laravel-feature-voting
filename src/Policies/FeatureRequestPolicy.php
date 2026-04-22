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

    public function view(Authenticatable $user, FeatureRequest $request): bool
    {
        return true;
    }

    public function create(Authenticatable $user): bool
    {
        return true;
    }

    public function vote(Authenticatable $user, FeatureRequest $request): bool
    {
        return true;
    }

    public function comment(Authenticatable $user, FeatureRequest $request): bool
    {
        return true;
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
