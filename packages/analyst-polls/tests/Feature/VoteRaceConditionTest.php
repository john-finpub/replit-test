<?php

declare(strict_types=1);

use TradeEngine\AnalystPolls\Models\AnalystAction;
use TradeEngine\AnalystPolls\Models\Poll;
use TradeEngine\AnalystPolls\Models\Vote;

test('database exception handler catches concurrent duplicate votes and returns 409', function () {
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
    ]);

    $fingerprint = 'test-fp-' . md5(uniqid());
    
    Vote::create([
        'poll_id' => $poll->id,
        'user_id' => null,
        'guest_fingerprint' => $fingerprint,
        'ip_hash' => hash('sha256', '192.168.1.1'),
        'choice' => 'agree',
    ]);

    Poll::resolving(function ($model) use ($poll) {
        if ($model->id === $poll->id) {
            $spy = \Mockery::spy($model);
            $spy->shouldReceive('hasVoted')->andReturn(false);
            return $spy;
        }
    });

    $response = $this->withCookie('analyst_poll_fp', $fingerprint)
        ->postJson("/analyst-polls/{$poll->id}/vote", ['choice' => 'disagree']);

    $response->assertStatus(409);
    $response->assertJsonFragment([
        'message' => 'You have already voted on this poll.',
    ]);

    expect(Vote::where('poll_id', $poll->id)->count())->toBe(1);
});

test('guest without fingerprint cookie is rejected', function () {
    $action = AnalystAction::create([
        'source_firm' => 'Morgan Stanley',
        'ticker' => 'TSLA',
        'new_rating' => 'Hold',
        'headline' => 'Test headline',
        'acted_at' => now(),
    ]);

    $poll = Poll::create([
        'analyst_action_id' => $action->id,
        'status' => 'active',
    ]);

    config(['analyst-polls.guest_voting_enabled' => false]);

    $response = $this->postJson("/analyst-polls/{$poll->id}/vote", ['choice' => 'agree']);

    $response->assertStatus(400);
    $response->assertJson([
        'message' => 'Unable to record vote. Please enable cookies or log in.',
    ]);
});

test('guest receives auto-generated fingerprint when cookie is missing', function () {
    $action = AnalystAction::create([
        'source_firm' => 'JP Morgan',
        'ticker' => 'NVDA',
        'new_rating' => 'Buy',
        'headline' => 'Test headline',
        'acted_at' => now(),
    ]);

    $poll = Poll::create([
        'analyst_action_id' => $action->id,
        'status' => 'active',
    ]);

    $response = $this->postJson("/analyst-polls/{$poll->id}/vote", ['choice' => 'agree']);

    $response->assertStatus(200);
    $response->assertJson(['message' => 'Vote recorded successfully!']);
    
    expect(Vote::where('poll_id', $poll->id)->exists())->toBeTrue();
    expect(Vote::where('poll_id', $poll->id)->first()->guest_fingerprint)->not->toBeNull();
});
