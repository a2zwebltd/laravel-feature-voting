<?php

namespace A2ZWeb\FeatureVoting\Database\Factories;

use A2ZWeb\FeatureVoting\Enums\FeatureRequestStatus;
use A2ZWeb\FeatureVoting\Models\FeatureRequest;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FeatureRequest>
 */
class FeatureRequestFactory extends Factory
{
    protected $model = FeatureRequest::class;

    public function definition(): array
    {
        return [
            'title' => fake()->sentence(5),
            'description' => fake()->paragraphs(2, true),
            'status' => FeatureRequestStatus::UnderReview,
            'votes_count' => 0,
            'comments_count' => 0,
        ];
    }

    public function published(): self
    {
        return $this->state(['published_at' => now()]);
    }

    /**
     * Waiting for moderation (only meaningful with moderation.enabled on).
     */
    public function pending(): self
    {
        return $this->state(['published_at' => null]);
    }

    public function withStatus(FeatureRequestStatus $status): self
    {
        return $this->state(['status' => $status]);
    }
}
