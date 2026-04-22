<?php

namespace A2ZWeb\FeatureVoting\Events;

use A2ZWeb\FeatureVoting\Enums\FeatureRequestStatus;
use A2ZWeb\FeatureVoting\Models\FeatureRequest;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class FeatureRequestStatusChanged
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public FeatureRequest $featureRequest,
        public FeatureRequestStatus $previousStatus,
        public FeatureRequestStatus $currentStatus,
    ) {}
}
