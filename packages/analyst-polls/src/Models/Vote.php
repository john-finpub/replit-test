<?php

declare(strict_types=1);

namespace TradeEngine\AnalystPolls\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vote extends Model
{
    protected $fillable = [
        'poll_id',
        'user_id',
        'guest_fingerprint',
        'ip_hash',
        'choice',
    ];

    public const CHOICE_AGREE = 'agree';
    public const CHOICE_DISAGREE = 'disagree';

    public function poll(): BelongsTo
    {
        return $this->belongsTo(Poll::class);
    }

    public function isAgree(): bool
    {
        return $this->choice === self::CHOICE_AGREE;
    }

    public function isDisagree(): bool
    {
        return $this->choice === self::CHOICE_DISAGREE;
    }
}
