<?php

declare(strict_types=1);

namespace TradeEngine\AnalystPolls\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PollSnapshot extends Model
{
    protected $fillable = [
        'poll_id',
        'snapshot_date',
        'total_votes',
        'agree_votes',
        'disagree_votes',
        'agree_percentage',
        'disagree_percentage',
        'analyst_action_snapshot',
    ];

    protected $casts = [
        'snapshot_date' => 'date',
        'agree_percentage' => 'decimal:2',
        'disagree_percentage' => 'decimal:2',
        'analyst_action_snapshot' => 'array',
    ];

    public function poll(): BelongsTo
    {
        return $this->belongsTo(Poll::class);
    }
}
