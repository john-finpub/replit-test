<?php

declare(strict_types=1);

namespace TradeEngine\AnalystPolls\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use TradeEngine\AnalystPolls\Models\Poll;
use TradeEngine\AnalystPolls\Models\Vote;

class VotedOnAnalystPoll
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public Poll $poll,
        public Vote $vote,
        public mixed $user = null
    ) {
    }
}
