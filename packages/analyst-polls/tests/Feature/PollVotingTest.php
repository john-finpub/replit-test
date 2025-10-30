<?php

declare(strict_types=1);

use TradeEngine\AnalystPolls\Models\AnalystAction;
use TradeEngine\AnalystPolls\Models\Poll;
use TradeEngine\AnalystPolls\Models\Vote;

test('user can vote on an active poll', function () {
    $action = AnalystAction::create([
        'source_firm' => 'Goldman Sachs',
        'ticker' => 'AAPL',
        'previous_rating' => 'Neutral',
        'new_rating' => 'Buy',
        'headline' => 'Goldman upgrades Apple',
        'acted_at' => now(),
    ]);

    $poll = Poll::create([
        'analyst_action_id' => $action->id,
        'status' => 'active',
    ]);

    $response = $this->postJson("/analyst-polls/{$poll->id}/vote", [
        'choice' => 'agree',
    ]);

    $response->assertStatus(200);
    $response->assertJson([
        'message' => 'Vote recorded successfully!',
    ]);

    expect(Vote::count())->toBe(1);
    expect($poll->fresh()->total_votes_cached)->toBe(1);
    expect($poll->fresh()->agree_votes_cached)->toBe(1);
});

test('cannot vote twice on the same poll', function () {
    $action = AnalystAction::create([
        'source_firm' => 'Morgan Stanley',
        'ticker' => 'TSLA',
        'previous_rating' => 'Buy',
        'new_rating' => 'Hold',
        'headline' => 'Morgan Stanley downgrades Tesla',
        'acted_at' => now(),
    ]);

    $poll = Poll::create([
        'analyst_action_id' => $action->id,
        'status' => 'active',
    ]);

    $this->postJson("/analyst-polls/{$poll->id}/vote", ['choice' => 'agree']);

    $response = $this->postJson("/analyst-polls/{$poll->id}/vote", [
        'choice' => 'disagree',
    ]);

    $response->assertStatus(409);
    $response->assertJson([
        'message' => 'You have already voted on this poll.',
    ]);

    expect(Vote::count())->toBe(1);
});

test('cannot vote on closed poll', function () {
    $action = AnalystAction::create([
        'source_firm' => 'JP Morgan',
        'ticker' => 'NVDA',
        'previous_rating' => 'Hold',
        'new_rating' => 'Buy',
        'headline' => 'JP Morgan upgrades NVIDIA',
        'acted_at' => now(),
    ]);

    $poll = Poll::create([
        'analyst_action_id' => $action->id,
        'status' => 'closed',
    ]);

    $response = $this->postJson("/analyst-polls/{$poll->id}/vote", [
        'choice' => 'agree',
    ]);

    $response->assertStatus(403);
    $response->assertJson([
        'message' => 'This poll is closed and no longer accepting votes.',
    ]);
});

test('vote percentages are calculated correctly', function () {
    $action = AnalystAction::create([
        'source_firm' => 'Goldman Sachs',
        'ticker' => 'AAPL',
        'previous_rating' => 'Neutral',
        'new_rating' => 'Buy',
        'headline' => 'Test headline',
        'acted_at' => now(),
    ]);

    $poll = Poll::create([
        'analyst_action_id' => $action->id,
        'status' => 'active',
        'total_votes_cached' => 10,
        'agree_votes_cached' => 7,
    ]);

    expect($poll->agree_percentage)->toBe(70.0);
    expect($poll->disagree_percentage)->toBe(30.0);
});
