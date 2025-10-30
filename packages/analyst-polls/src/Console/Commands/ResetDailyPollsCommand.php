<?php

declare(strict_types=1);

namespace TradeEngine\AnalystPolls\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class ResetDailyPollsCommand extends Command
{
    protected $signature = 'analyst-polls:reset-daily';

    protected $description = 'Daily scheduled task: Snapshot yesterday\'s polls and reset for new trading day';

    public function handle(): int
    {
        $this->info('=== Daily Poll Reset Job ===');
        $this->info('Time: ' . Carbon::now()->toDateTimeString());
        
        // Snapshot yesterday's results
        $this->info("\n1. Creating snapshots of yesterday's polls...");
        $exitCode = Artisan::call('analyst-polls:snapshot', [
            '--date' => Carbon::yesterday()->toDateString(),
            '--reset' => true,
        ]);

        if ($exitCode !== 0) {
            $this->error('Snapshot command failed!');
            return self::FAILURE;
        }

        $this->info(Artisan::output());

        // Sync new analyst actions
        $this->info("\n2. Syncing latest analyst actions from TrendSeekerMax...");
        $exitCode = Artisan::call('analyst-polls:sync');

        if ($exitCode !== 0) {
            $this->error('Sync command failed!');
            return self::FAILURE;
        }

        $this->info(Artisan::output());

        $this->info("\n=== Daily Reset Complete ===");
        return self::SUCCESS;
    }
}
