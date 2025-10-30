<?php

declare(strict_types=1);

namespace TradeEngine\AnalystPolls\Console\Commands;

use Illuminate\Console\Command;
use TradeEngine\AnalystPolls\Jobs\FetchAnalystActions;

class SyncAnalystActions extends Command
{
    protected $signature = 'analyst-polls:sync 
                            {--hours-back= : Hours to look back for analyst actions}
                            {--max-polls= : Maximum number of polls to create}';

    protected $description = 'Sync analyst upgrade/downgrade actions from TrendSeekerMax API';

    public function handle(): int
    {
        $hoursBack = $this->option('hours-back') 
            ? (int) $this->option('hours-back') 
            : null;
            
        $maxPolls = $this->option('max-polls') 
            ? (int) $this->option('max-polls') 
            : null;

        $this->info('Syncing analyst actions...');

        try {
            FetchAnalystActions::dispatch($hoursBack, $maxPolls);
            
            $this->info('Sync job dispatched successfully!');
            
            return self::SUCCESS;
        } catch (\Exception $e) {
            $this->error('Failed to dispatch sync job: ' . $e->getMessage());
            
            return self::FAILURE;
        }
    }
}
