<?php

namespace A2ZWeb\FeatureVoting\Traits;

use A2ZWeb\FeatureVoting\Models\FeatureRequest;
use A2ZWeb\FeatureVoting\Models\FeatureRequestComment;
use A2ZWeb\FeatureVoting\Models\FeatureRequestVote;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Optional trait for your User model — adds relationships.
 * Not required: the package works without it.
 */
trait HasFeatureVoting
{
    public function featureRequests(): HasMany
    {
        return $this->hasMany(FeatureRequest::class, 'user_id');
    }

    public function featureRequestVotes(): HasMany
    {
        return $this->hasMany(FeatureRequestVote::class, 'user_id');
    }

    public function featureRequestComments(): HasMany
    {
        return $this->hasMany(FeatureRequestComment::class, 'user_id');
    }
}
