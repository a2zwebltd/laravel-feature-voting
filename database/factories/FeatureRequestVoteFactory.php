<?php

namespace A2ZWeb\FeatureVoting\Database\Factories;

use A2ZWeb\FeatureVoting\Models\FeatureRequest;
use A2ZWeb\FeatureVoting\Models\FeatureRequestVote;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FeatureRequestVote>
 */
class FeatureRequestVoteFactory extends Factory
{
    protected $model = FeatureRequestVote::class;

    public function definition(): array
    {
        return [
            'feature_request_id' => FeatureRequest::factory(),
        ];
    }
}
