<?php

namespace A2ZWeb\FeatureVoting\Models;

use A2ZWeb\FeatureVoting\Database\Factories\FeatureRequestFactory;
use A2ZWeb\FeatureVoting\Enums\FeatureRequestStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property int|null $user_id
 * @property string $title
 * @property string $slug
 * @property string $description
 * @property FeatureRequestStatus $status
 * @property int $votes_count
 * @property int $comments_count
 * @property string|null $admin_response
 * @property Carbon|null $admin_responded_at
 * @property array<string, mixed>|null $metadata
 */
class FeatureRequest extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    protected $attributes = [
        'votes_count' => 0,
        'comments_count' => 0,
    ];

    public function getTable(): string
    {
        return config('feature-voting.tables.prefix', '').'feature_requests';
    }

    protected function casts(): array
    {
        return [
            'status' => FeatureRequestStatus::class,
            'votes_count' => 'integer',
            'comments_count' => 'integer',
            'admin_responded_at' => 'datetime',
            'metadata' => 'array',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $request): void {
            if (empty($request->slug)) {
                $request->slug = static::generateUniqueSlug($request->title);
            }

            if (empty($request->status)) {
                $request->status = FeatureRequestStatus::UnderReview;
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function user(): BelongsTo
    {
        $userModel = config('feature-voting.user_model')
            ?? config('auth.providers.'.config('auth.guards.web.provider', 'users').'.model');

        return $this->belongsTo($userModel, 'user_id');
    }

    public function votes(): HasMany
    {
        return $this->hasMany(FeatureRequestVote::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(FeatureRequestComment::class);
    }

    public function scopeTop(Builder $query): Builder
    {
        return $query->orderByDesc('votes_count')->orderByDesc('created_at');
    }

    public function scopeNewest(Builder $query): Builder
    {
        return $query->orderByDesc('created_at');
    }

    public function scopeWithStatus(Builder $query, FeatureRequestStatus|string $status): Builder
    {
        $value = $status instanceof FeatureRequestStatus ? $status->value : $status;

        return $query->where('status', $value);
    }

    protected static function newFactory(): Factory
    {
        return FeatureRequestFactory::new();
    }

    protected static function generateUniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'request';
        $slug = $base;
        $i = 2;

        while (static::query()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
