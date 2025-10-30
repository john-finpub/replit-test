<?php

declare(strict_types=1);

namespace TradeEngine\AnalystPolls\Database\Seeders;

use Illuminate\Database\Seeder;
use TradeEngine\AnalystPolls\Models\AnalystAction;
use TradeEngine\AnalystPolls\Models\Poll;
use Carbon\Carbon;

class DemoPollsSeeder extends Seeder
{
    public function run(): void
    {
        $actions = [
            [
                'source_firm' => 'Goldman Sachs',
                'ticker' => 'AAPL',
                'previous_rating' => 'Neutral',
                'new_rating' => 'Buy',
                'headline' => 'Goldman Sachs upgrades Apple Inc. on strong iPhone demand',
                'acted_at' => Carbon::now()->subHours(2),
            ],
            [
                'source_firm' => 'Morgan Stanley',
                'ticker' => 'TSLA',
                'previous_rating' => 'Overweight',
                'new_rating' => 'Equal-Weight',
                'headline' => 'Morgan Stanley downgrades Tesla citing valuation concerns',
                'acted_at' => Carbon::now()->subHours(5),
            ],
            [
                'source_firm' => 'JP Morgan',
                'ticker' => 'NVDA',
                'previous_rating' => 'Hold',
                'new_rating' => 'Overweight',
                'headline' => 'JP Morgan upgrades NVIDIA on AI chip demand growth',
                'acted_at' => Carbon::now()->subHours(8),
            ],
        ];

        foreach ($actions as $actionData) {
            $action = AnalystAction::create($actionData);
            
            Poll::create([
                'analyst_action_id' => $action->id,
                'status' => 'active',
                'total_votes_cached' => 0,
                'agree_votes_cached' => 0,
            ]);
        }
    }
}
