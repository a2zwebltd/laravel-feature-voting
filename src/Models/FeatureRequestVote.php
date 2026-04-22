<?php

namespace A2ZWeb\FeatureVoting\Models;

use A2ZWeb\FeatureVoting\Database\Factories\FeatureRequestVoteFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $feature_request_id
 * @property int $user_id
 */
class FeatureRequestVote extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected static function newFactory(): Factory
    {
        return FeatureRequestVoteFactory::new();
    }

    public function getTable(): string
    {
        return config('feature-voting.tables.prefix', '').'feature_request_votes';
    }

    public function featureRequest(): BelongsTo
    {
        return $this->belongsTo(FeatureRequest::class);
    }

    public function user(): BelongsTo
    {
        $userModel = config('feature-voting.user_model')
            ?? config('auth.providers.'.config('auth.guards.web.provider', 'users').'.model');

        return $this->belongsTo($userModel, 'user_id');
    }
}
