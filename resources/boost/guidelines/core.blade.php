## Feature Voting (a2zwebltd/laravel-feature-voting)
- Write submissions, votes, comments and status changes only through `A2ZWeb\FeatureVoting\Services\FeatureVotingService`: `votes_count`/`comments_count` are denormalized and the package events fire there. For integration details, use the `feature-voting-integration` skill.
