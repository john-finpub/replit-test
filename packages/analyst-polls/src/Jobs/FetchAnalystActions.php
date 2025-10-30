<?php

declare(strict_types=1);

namespace TradeEngine\AnalystPolls\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use TradeEngine\AnalystPolls\Models\AnalystAction;
use TradeEngine\AnalystPolls\Models\Poll;
use Carbon\Carbon;

class FetchAnalystActions implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        private ?int $hoursBack = null,
        private ?int $maxPolls = null
    ) {
        $this->hoursBack = $hoursBack ?? config('analyst-polls.hours_back', 24);
        $this->maxPolls = $maxPolls ?? config('analyst-polls.max_polls', 3);
    }

    public function handle(): void
    {
        try {
            $baseUrl = config('analyst-polls.api.base_url');
            $timeout = config('analyst-polls.api.timeout', 30);

            $upgradesDowngrades = $this->fetchUpgradesDowngrades($baseUrl, $timeout);
            
            if (empty($upgradesDowngrades)) {
                Log::info('No upgrades/downgrades found from API');
                return;
            }

            $socialSentimentTickers = $this->fetchSentimentTickers($baseUrl . config('analyst-polls.api.endpoints.social_sentiment'), $timeout);
            $newsSentimentTickers = $this->fetchSentimentTickers($baseUrl . config('analyst-polls.api.endpoints.news_sentiment'), $timeout);
            
            $allSentimentTickers = array_unique(array_merge($socialSentimentTickers, $newsSentimentTickers));

            $intersectedActions = array_filter($upgradesDowngrades, function ($action) use ($allSentimentTickers) {
                return in_array($action['ticker'] ?? '', $allSentimentTickers);
            });

            $selectedActions = !empty($intersectedActions)
                ? array_slice($intersectedActions, 0, $this->maxPolls)
                : array_slice($upgradesDowngrades, 0, $this->maxPolls);

            foreach ($selectedActions as $actionData) {
                $this->createAnalystActionAndPoll($actionData);
            }

            Log::info('Successfully synced analyst actions', ['count' => count($selectedActions)]);

        } catch (\Exception $e) {
            Log::error('Failed to fetch analyst actions', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            throw $e;
        }
    }

    private function fetchUpgradesDowngrades(string $baseUrl, int $timeout): array
    {
        $endpoint = $baseUrl . config('analyst-polls.api.endpoints.upgrades_downgrades');
        $url = $endpoint . '?hours_back=' . $this->hoursBack;

        $response = Http::timeout($timeout)->get($url);

        if (!$response->successful()) {
            Log::warning('Failed to fetch upgrades/downgrades', ['status' => $response->status()]);
            return [];
        }

        return $response->json() ?? [];
    }

    private function fetchSentimentTickers(string $url, int $timeout): array
    {
        try {
            $response = Http::timeout($timeout)->get($url);

            if (!$response->successful()) {
                return [];
            }

            $data = $response->json() ?? [];
            
            return array_map(fn ($item) => $item['ticker'] ?? $item['symbol'] ?? '', $data);
        } catch (\Exception $e) {
            Log::warning('Failed to fetch sentiment tickers', ['error' => $e->getMessage()]);
            return [];
        }
    }

    private function createAnalystActionAndPoll(array $data): void
    {
        $action = AnalystAction::updateOrCreate(
            [
                'ticker' => $data['ticker'] ?? $data['symbol'] ?? '',
                'source_firm' => $data['source_firm'] ?? $data['firm'] ?? 'Unknown',
                'acted_at' => isset($data['acted_at']) ? Carbon::parse($data['acted_at']) : now(),
            ],
            [
                'previous_rating' => $data['previous_rating'] ?? $data['old_rating'] ?? null,
                'new_rating' => $data['new_rating'] ?? $data['rating'] ?? 'Unknown',
                'headline' => $data['headline'] ?? $data['title'] ?? '',
                'meta' => $data,
            ]
        );

        Poll::firstOrCreate(
            ['analyst_action_id' => $action->id],
            ['status' => 'active']
        );
    }
}
