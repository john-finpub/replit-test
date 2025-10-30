<?php

declare(strict_types=1);

namespace TradeEngine\AnalystPolls\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use TradeEngine\AnalystPolls\Http\Requests\VoteRequest;
use TradeEngine\AnalystPolls\Models\Poll;
use TradeEngine\AnalystPolls\Models\Vote;
use TradeEngine\AnalystPolls\Events\VotedOnAnalystPoll;

class PollController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $limit = $request->integer('limit', 3);
        
        $polls = Poll::with('analystAction')
            ->active()
            ->recent()
            ->limit($limit)
            ->get()
            ->map(fn ($poll) => [
                'id' => $poll->id,
                'headline' => $poll->analystAction->formatted_headline,
                'ticker' => $poll->analystAction->ticker,
                'source_firm' => $poll->analystAction->source_firm,
                'previous_rating' => $poll->analystAction->previous_rating,
                'new_rating' => $poll->analystAction->new_rating,
                'status' => $poll->status,
                'total_votes' => $poll->total_votes_cached,
                'agree_votes' => $poll->agree_votes_cached,
                'agree_percentage' => $poll->agree_percentage,
                'disagree_percentage' => $poll->disagree_percentage,
                'created_at' => $poll->created_at->toIso8601String(),
            ]);

        return response()->json(['polls' => $polls]);
    }

    public function vote(VoteRequest $request, Poll $poll): JsonResponse
    {
        if ($poll->isClosed()) {
            return response()->json([
                'message' => 'This poll is closed and no longer accepting votes.',
                'poll' => $this->getPollData($poll),
            ], 403);
        }

        $userId = $request->user()?->id;
        $ipHash = hash('sha256', $request->ip() ?? 'unknown');
        $fingerprint = $this->ensureGuestFingerprint($request);
        
        if (!$userId && !$fingerprint) {
            return response()->json([
                'message' => 'Unable to record vote. Please enable cookies or log in.',
            ], 400);
        }
        
        if ($poll->hasVoted($userId, $fingerprint)) {
            return response()->json([
                'message' => 'You have already voted on this poll.',
                'poll' => $this->getPollData($poll),
            ], 409);
        }

        try {
            DB::transaction(function () use ($poll, $request, $userId, $fingerprint, $ipHash) {
                $vote = Vote::create([
                    'poll_id' => $poll->id,
                    'user_id' => $userId,
                    'guest_fingerprint' => $fingerprint,
                    'ip_hash' => $ipHash,
                    'choice' => $request->validated()['choice'],
                ]);

                $poll->increment('total_votes_cached');
                
                if ($vote->isAgree()) {
                    $poll->increment('agree_votes_cached');
                }

                $poll->refresh();

                event(new VotedOnAnalystPoll($poll, $vote, $request->user()));
            });
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() === '23000' || str_contains($e->getMessage(), 'Duplicate entry')) {
                return response()->json([
                    'message' => 'You have already voted on this poll.',
                    'poll' => $this->getPollData($poll->fresh()),
                ], 409);
            }
            
            return response()->json([
                'message' => 'Failed to record your vote. Please try again.',
                'error' => config('app.debug') ? $e->getMessage() : 'Database error',
            ], 500);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to record your vote. Please try again.',
                'error' => config('app.debug') ? $e->getMessage() : 'Unknown error',
            ], 500);
        }

        return response()->json([
            'message' => 'Vote recorded successfully!',
            'poll' => $this->getPollData($poll->fresh()),
        ], 200);
    }

    private function ensureGuestFingerprint(Request $request): ?string
    {
        if (!config('analyst-polls.guest_voting_enabled')) {
            return null;
        }

        if ($request->user()) {
            return null;
        }

        $cookieName = 'analyst_poll_fp';
        $fingerprint = $request->cookie($cookieName);

        if (!$fingerprint) {
            $fingerprint = hash('sha256', uniqid('guest_', true) . $request->ip() . microtime(true));
            cookie()->queue($cookieName, $fingerprint, 60 * 24 * 365);
        }

        return $fingerprint;
    }

    private function getPollData(Poll $poll): array
    {
        return [
            'id' => $poll->id,
            'total_votes' => $poll->total_votes_cached,
            'agree_votes' => $poll->agree_votes_cached,
            'agree_percentage' => $poll->agree_percentage,
            'disagree_percentage' => $poll->disagree_percentage,
            'status' => $poll->status,
        ];
    }
}
