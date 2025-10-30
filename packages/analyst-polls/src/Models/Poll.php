<?php

declare(strict_types=1);

namespace TradeEngine\AnalystPolls\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class Poll extends Model
{
    protected $fillable = [
        'analyst_action_id',
        'status',
        'total_votes_cached',
        'agree_votes_cached',
    ];

    protected $casts = [
        'total_votes_cached' => 'integer',
        'agree_votes_cached' => 'integer',
    ];

    public function analystAction(): BelongsTo
    {
        return $this->belongsTo(AnalystAction::class);
    }

    public function votes(): HasMany
    {
        return $this->hasMany(Vote::class);
    }

    public function snapshots(): HasMany
    {
        return $this->hasMany(PollSnapshot::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    public function scopeClosed(Builder $query): Builder
    {
        return $query->where('status', 'closed');
    }

    public function scopeRecent(Builder $query): Builder
    {
        return $query->orderBy('created_at', 'desc');
    }

    public function getAgreePercentageAttribute(): float
    {
        if ($this->total_votes_cached === 0) {
            return 0.0;
        }

        return round(($this->agree_votes_cached / $this->total_votes_cached) * 100, 1);
    }

    public function getDisagreePercentageAttribute(): float
    {
        return round(100 - $this->agree_percentage, 1);
    }

    public function hasVoted(?int $userId, ?string $fingerprint = null): bool
    {
        $query = $this->votes();

        if ($userId) {
            $query->where('user_id', $userId);
        } elseif ($fingerprint) {
            $query->where('guest_fingerprint', $fingerprint);
        } else {
            return false;
        }

        return $query->exists();
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isClosed(): bool
    {
        return $this->status === 'closed';
    }

    public function close(): bool
    {
        return $this->update(['status' => 'closed']);
    }
}
