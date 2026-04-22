<?php

namespace A2ZWeb\FeatureVoting\Events;

use A2ZWeb\FeatureVoting\Models\FeatureRequest;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class FeatureRequestCreated
{
    use Dispatchable, SerializesModels;

    public function __construct(public FeatureRequest $featureRequest) {}
}
