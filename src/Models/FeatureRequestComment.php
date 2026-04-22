<?php

namespace A2ZWeb\FeatureVoting\Models;

use A2ZWeb\FeatureVoting\Database\Factories\FeatureRequestCommentFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property int $feature_request_id
 * @property int|null $user_id
 * @property string $body
 * @property bool $is_admin_response
 */
class FeatureRequestComment extends Model
{
    use HasFactory, SoftDeletes;

    protected static function newFactory(): Factory
    {
        return FeatureRequestCommentFactory::new();
    }

    protected $guarded = [];

    protected $attributes = [
        'is_admin_response' => false,
    ];

    public function getTable(): string
    {
        return config('feature-voting.tables.prefix', '').'feature_request_comments';
    }

    protected function casts(): array
    {
        return [
            'is_admin_response' => 'boolean',
        ];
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
