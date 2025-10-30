<?php

declare(strict_types=1);

namespace TradeEngine\AnalystPolls;

use Illuminate\Support\ServiceProvider;
use Illuminate\Console\Scheduling\Schedule;
use TradeEngine\AnalystPolls\Console\Commands\SyncAnalystActions;

class AnalystPollsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/analyst-polls.php', 'analyst-polls');
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');
        $this->loadRoutesFrom(__DIR__ . '/../routes/api.php');
        
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'analyst-polls');
        
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/analyst-polls.php' => config_path('analyst-polls.php'),
            ], 'analyst-polls-config');

            $this->publishes([
                __DIR__ . '/../database/migrations' => database_path('migrations'),
            ], 'analyst-polls-migrations');

            $this->publishes([
                __DIR__ . '/../resources/views' => resource_path('views/vendor/analyst-polls'),
            ], 'analyst-polls-views');

            $this->publishes([
                __DIR__ . '/../resources/js' => public_path('vendor/analyst-polls/js'),
            ], 'analyst-polls-assets');

            $this->commands([
                SyncAnalystActions::class,
            ]);
        }

        $this->callAfterResolving(Schedule::class, function (Schedule $schedule) {
            $schedule->command('analyst-polls:sync')->hourly();
        });
    }
}
