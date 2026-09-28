<?php

namespace A2ZWeb\FeatureVoting\Models;

use A2ZWeb\FeatureVoting\Database\Factories\FeatureRequestFactory;
use A2ZWeb\FeatureVoting\Enums\FeatureRequestStatus;
use A2ZWeb\FeatureVoting\Services\FeatureVotingService;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use LogicException;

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
 * @property Carbon|null $published_at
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
            'published_at' => 'datetime',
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

            $request->fillPublishedAtOnCreate();
        });
    }

    public static function moderationEnabled(): bool
    {
        return (bool) config('feature-voting.moderation.enabled', false);
    }

    /**
     * Public to everyone. Always true while moderation is off, whatever the
     * column says (or whether it exists at all).
     */
    public function isPublished(): bool
    {
        return ! static::moderationEnabled() || $this->published_at !== null;
    }

    public function isPendingApproval(): bool
    {
        return ! $this->isPublished();
    }

    public function isOwnedBy(?Authenticatable $user): bool
    {
        return $user !== null
            && $this->user_id !== null
            && (string) $this->user_id === (string) $user->getAuthIdentifier();
    }

    /**
     * Published requests are visible to everyone; a pending one only to its
     * author and to admins.
     */
    public function isVisibleTo(?Authenticatable $user): bool
    {
        if ($this->isPublished() || $this->isOwnedBy($user)) {
            return true;
        }

        return $user !== null && app(FeatureVotingService::class)->isAdmin($user);
    }

    /**
     * Only published requests. A no-op while moderation is off, so hosts
     * without the published_at column keep working.
     */
    public function scopePublished(Builder $query): Builder
    {
        if (! static::moderationEnabled()) {
            return $query;
        }

        return $query->whereNotNull($query->qualifyColumn('published_at'));
    }

    /**
     * What a given user may see on the board: everything for admins, and
     * published requests plus their own pending ones for everybody else.
     * A no-op while moderation is off.
     */
    public function scopeVisibleTo(Builder $query, ?Authenticatable $user): Builder
    {
        if (! static::moderationEnabled()) {
            return $query;
        }

        if ($user === null) {
            return $query->published();
        }

        if (app(FeatureVotingService::class)->isAdmin($user)) {
            return $query;
        }

        return $query->where(function (Builder $query) use ($user): void {
            $query->whereNotNull($query->qualifyColumn('published_at'))
                ->orWhere($query->qualifyColumn('user_id'), $user->getAuthIdentifier());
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

    /**
     * Held for approval when moderation is on, published right away when it is
     * off. An explicit published_at (e.g. from a factory state) wins. With
     * moderation off and no published_at column the attribute is left out.
     */
    protected function fillPublishedAtOnCreate(): void
    {
        if (array_key_exists('published_at', $this->getAttributes())) {
            return;
        }

        if (! $this->hasPublishedAtColumn()) {
            if (static::moderationEnabled()) {
                throw new LogicException(
                    'feature-voting.moderation.enabled is on but the '.$this->getTable().'.published_at column is missing. '
                    .'Run: php artisan vendor:publish --tag=feature-voting-moderation-migration && php artisan migrate'
                );
            }

            return;
        }

        $this->published_at = static::moderationEnabled() ? null : $this->freshTimestamp();
    }

    protected function hasPublishedAtColumn(): bool
    {
        return Schema::connection($this->getConnectionName())->hasColumn($this->getTable(), 'published_at');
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
