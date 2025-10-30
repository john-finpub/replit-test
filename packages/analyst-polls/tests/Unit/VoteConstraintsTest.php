<?php

declare(strict_types=1);

use TradeEngine\AnalystPolls\Models\AnalystAction;
use TradeEngine\AnalystPolls\Models\Poll;
use TradeEngine\AnalystPolls\Models\Vote;

test('database constraint prevents duplicate votes from same guest fingerprint', function () {
    $action = AnalystAction::create([
        'source_firm' => 'Goldman Sachs',
        'ticker' => 'AAPL',
        'new_rating' => 'Buy',
        'headline' => 'Test',
        'acted_at' => now(),
    ]);

    $poll = Poll::create([
        'analyst_action_id' => $action->id,
        'status' => 'active',
    ]);

    Vote::create([
        'poll_id' => $poll->id,
        'user_id' => null,
        'guest_fingerprint' => 'test-fp-123',
        'ip_hash' => hash('sha256', '192.168.1.1'),
        'choice' => 'agree',
    ]);

    expect(fn () => Vote::create([
        'poll_id' => $poll->id,
        'user_id' => null,
        'guest_fingerprint' => 'test-fp-123',
        'ip_hash' => hash('sha256', '192.168.1.1'),
        'choice' => 'disagree',
    ]))->toThrow(\Illuminate\Database\QueryException::class);
});

test('database constraint prevents duplicate votes from same user', function () {
    $action = AnalystAction::create([
        'source_firm' => 'Morgan Stanley',
        'ticker' => 'TSLA',
        'new_rating' => 'Hold',
        'headline' => 'Test',
        'acted_at' => now(),
    ]);

    $poll = Poll::create([
        'analyst_action_id' => $action->id,
        'status' => 'active',
    ]);

    Vote::create([
        'poll_id' => $poll->id,
        'user_id' => 456,
        'guest_fingerprint' => null,
        'ip_hash' => hash('sha256', '10.0.0.1'),
        'choice' => 'agree',
    ]);

    expect(fn () => Vote::create([
        'poll_id' => $poll->id,
        'user_id' => 456,
        'guest_fingerprint' => null,
        'ip_hash' => hash('sha256', '10.0.0.1'),
        'choice' => 'disagree',
    ]))->toThrow(\Illuminate\Database\QueryException::class);
});

test('different users can vote on same poll', function () {
    $action = AnalystAction::create([
        'source_firm' => 'JP Morgan',
        'ticker' => 'NVDA',
        'new_rating' => 'Overweight',
        'headline' => 'Test',
        'acted_at' => now(),
    ]);

    $poll = Poll::create([
        'analyst_action_id' => $action->id,
        'status' => 'active',
    ]);

    Vote::create([
        'poll_id' => $poll->id,
        'user_id' => 1,
        'guest_fingerprint' => null,
        'ip_hash' => hash('sha256', '10.0.0.1'),
        'choice' => 'agree',
    ]);

    Vote::create([
        'poll_id' => $poll->id,
        'user_id' => 2,
        'guest_fingerprint' => null,
        'ip_hash' => hash('sha256', '10.0.0.2'),
        'choice' => 'disagree',
    ]);

    expect(Vote::where('poll_id', $poll->id)->count())->toBe(2);
});
