<?php

namespace A2ZWeb\FeatureVoting\Events;

use A2ZWeb\FeatureVoting\Models\FeatureRequestComment;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class FeatureRequestCommented
{
    use Dispatchable, SerializesModels;

    public function __construct(public FeatureRequestComment $comment) {}
}
