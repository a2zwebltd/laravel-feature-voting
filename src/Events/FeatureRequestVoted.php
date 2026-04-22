<?php

namespace A2ZWeb\FeatureVoting\Events;

use A2ZWeb\FeatureVoting\Models\FeatureRequest;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class FeatureRequestVoted
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public FeatureRequest $featureRequest,
        public Authenticatable $user,
        public bool $voted,
    ) {}
}
