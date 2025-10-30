<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use TradeEngine\AnalystPolls\Http\Controllers\PollController;

Route::prefix('api/analyst-polls')
    ->name('api.analyst-polls.')
    ->middleware(['api', 'throttle:' . config('analyst-polls.rate_limit.votes', 60)])
    ->group(function () {
        Route::get('/', [PollController::class, 'index'])->name('index');
        Route::post('/{poll}/vote', [PollController::class, 'vote'])->name('vote');
    });
