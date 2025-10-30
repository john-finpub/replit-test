<?php

declare(strict_types=1);

namespace TradeEngine\AnalystPolls\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use TradeEngine\AnalystPolls\AnalystPollsServiceProvider;

class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            AnalystPollsServiceProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('database.default', 'testing');
        $app['config']->set('database.connections.testing', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ]);

        $app['config']->set('analyst-polls.guest_voting_enabled', true);
        $app['config']->set('analyst-polls.max_polls', 3);
        $app['config']->set('analyst-polls.hours_back', 24);
    }

    protected function defineDatabaseMigrations(): void
    {
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');
    }
}
