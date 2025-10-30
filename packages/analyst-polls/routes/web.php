<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use TradeEngine\AnalystPolls\Http\Controllers\PollController;

Route::prefix('analyst-polls')
    ->name('analyst-polls.')
    ->middleware('web')
    ->group(function () {
        Route::get('/', [PollController::class, 'index'])->name('index');
        Route::post('/{poll}/vote', [PollController::class, 'vote'])->name('vote');
    });
