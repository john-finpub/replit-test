<?php

declare(strict_types=1);

namespace TradeEngine\AnalystPolls\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use TradeEngine\AnalystPolls\Models\Poll;
use TradeEngine\AnalystPolls\Models\PollSnapshot;

class SnapshotPollsCommand extends Command
{
    protected $signature = 'analyst-polls:snapshot
                            {--date= : The snapshot date (defaults to yesterday)}
                            {--reset : Reset polls after snapshotting}';

    protected $description = 'Take a snapshot of poll results and optionally reset them';

    public function handle(): int
    {
        $snapshotDate = $this->option('date')
            ? Carbon::parse($this->option('date'))
            : Carbon::yesterday();

        $this->info("Creating snapshots for {$snapshotDate->toDateString()}...");

        $polls = Poll::with('analystAction')->get();
        $snapshotCount = 0;

        DB::beginTransaction();

        try {
            foreach ($polls as $poll) {
                // Skip if no votes
                if ($poll->total_votes_cached === 0) {
                    $this->line("Skipping poll #{$poll->id} (no votes)");
                    continue;
                }

                // Create snapshot
                $snapshot = PollSnapshot::updateOrCreate(
                    [
                        'poll_id' => $poll->id,
                        'snapshot_date' => $snapshotDate,
                    ],
                    [
                        'total_votes' => $poll->total_votes_cached,
                        'agree_votes' => $poll->agree_votes_cached,
                        'disagree_votes' => $poll->total_votes_cached - $poll->agree_votes_cached,
                        'agree_percentage' => $poll->agree_percentage,
                        'disagree_percentage' => 100 - $poll->agree_percentage,
                        'analyst_action_snapshot' => [
                            'analyst_name' => $poll->analystAction->analyst_name,
                            'ticker_symbol' => $poll->analystAction->ticker_symbol,
                            'action_type' => $poll->analystAction->action_type,
                            'rating_change' => $poll->analystAction->rating_change,
                            'price_target' => $poll->analystAction->price_target,
                        ],
                    ]
                );

                $snapshotCount++;
                $this->info("✓ Snapshot created for poll #{$poll->id} ({$poll->total_votes_cached} votes)");
            }

            // Reset polls if requested
            if ($this->option('reset')) {
                $this->info("\nResetting polls...");
                
                DB::table('votes')->delete();
                Poll::query()->update([
                    'total_votes_cached' => 0,
                    'agree_votes_cached' => 0,
                ]);

                $this->info("✓ All polls reset");
            }

            DB::commit();

            $this->info("\n✓ Successfully created {$snapshotCount} snapshot(s)");
            return self::SUCCESS;

        } catch (\Exception $e) {
            DB::rollBack();
            $this->error("Failed to create snapshots: {$e->getMessage()}");
            return self::FAILURE;
        }
    }
}
