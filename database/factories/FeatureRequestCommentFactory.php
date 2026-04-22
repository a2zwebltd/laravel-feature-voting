<?php

namespace A2ZWeb\FeatureVoting\Database\Factories;

use A2ZWeb\FeatureVoting\Models\FeatureRequest;
use A2ZWeb\FeatureVoting\Models\FeatureRequestComment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FeatureRequestComment>
 */
class FeatureRequestCommentFactory extends Factory
{
    protected $model = FeatureRequestComment::class;

    public function definition(): array
    {
        return [
            'feature_request_id' => FeatureRequest::factory(),
            'body' => fake()->paragraph(),
            'is_admin_response' => false,
        ];
    }

    public function asAdminResponse(): self
    {
        return $this->state(['is_admin_response' => true]);
    }
}
