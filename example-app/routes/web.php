<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('polls-demo');
});

Route::get('/polls/history', function () {
    return view('polls-history');
});
