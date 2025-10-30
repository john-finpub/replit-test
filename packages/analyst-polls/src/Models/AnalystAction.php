<?php

declare(strict_types=1);

namespace TradeEngine\AnalystPolls\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class AnalystAction extends Model
{
    protected $fillable = [
        'source_firm',
        'ticker',
        'previous_rating',
        'new_rating',
        'headline',
        'acted_at',
        'meta',
    ];

    protected $casts = [
        'acted_at' => 'datetime',
        'meta' => 'array',
    ];

    public function poll(): HasOne
    {
        return $this->hasOne(Poll::class);
    }

    public function getFormattedHeadlineAttribute(): string
    {
        $action = $this->previous_rating
            ? "changed rating on \${$this->ticker} from {$this->previous_rating} → {$this->new_rating}"
            : "rated \${$this->ticker} as {$this->new_rating}";

        return "{$this->source_firm} {$action}";
    }
}
