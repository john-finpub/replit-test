<?php

declare(strict_types=1);

use TradeEngine\AnalystPolls\Models\AnalystAction;
use TradeEngine\AnalystPolls\Models\Poll;

test('can list active polls', function () {
    $action1 = AnalystAction::create([
        'source_firm' => 'Goldman Sachs',
        'ticker' => 'AAPL',
        'previous_rating' => 'Neutral',
        'new_rating' => 'Buy',
        'headline' => 'Goldman upgrades Apple',
        'acted_at' => now()->subHours(1),
    ]);

    $action2 = AnalystAction::create([
        'source_firm' => 'Morgan Stanley',
        'ticker' => 'TSLA',
        'previous_rating' => 'Buy',
        'new_rating' => 'Hold',
        'headline' => 'Morgan Stanley downgrades Tesla',
        'acted_at' => now()->subHours(2),
    ]);

    Poll::create(['analyst_action_id' => $action1->id, 'status' => 'active']);
    Poll::create(['analyst_action_id' => $action2->id, 'status' => 'active']);
    
    $closedAction = AnalystAction::create([
        'source_firm' => 'JP Morgan',
        'ticker' => 'NVDA',
        'previous_rating' => 'Hold',
        'new_rating' => 'Buy',
        'headline' => 'JP Morgan upgrades NVIDIA',
        'acted_at' => now()->subHours(3),
    ]);
    Poll::create(['analyst_action_id' => $closedAction->id, 'status' => 'closed']);

    $response = $this->getJson('/analyst-polls');

    $response->assertStatus(200);
    $response->assertJsonCount(2, 'polls');
    $response->assertJsonStructure([
        'polls' => [
            '*' => [
                'id',
                'headline',
                'ticker',
                'source_firm',
                'total_votes',
                'agree_percentage',
                'disagree_percentage',
            ],
        ],
    ]);
});

test('polls are ordered by most recent first', function () {
    $olderAction = AnalystAction::create([
        'source_firm' => 'Older Firm',
        'ticker' => 'OLD',
        'new_rating' => 'Buy',
        'headline' => 'Older action',
        'acted_at' => now()->subDays(2),
    ]);

    $newerAction = AnalystAction::create([
        'source_firm' => 'Newer Firm',
        'ticker' => 'NEW',
        'new_rating' => 'Sell',
        'headline' => 'Newer action',
        'acted_at' => now()->subHours(1),
    ]);

    $olderPoll = Poll::create(['analyst_action_id' => $olderAction->id, 'status' => 'active']);
    $newerPoll = Poll::create(['analyst_action_id' => $newerAction->id, 'status' => 'active']);

    $response = $this->getJson('/analyst-polls');

    $polls = $response->json('polls');
    expect($polls[0]['id'])->toBe($newerPoll->id);
    expect($polls[1]['id'])->toBe($olderPoll->id);
});
