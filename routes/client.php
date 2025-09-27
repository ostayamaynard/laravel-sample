<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\LogController;

Route::post('/log', [LogController::class, 'log'])
    ->middleware('auth:client');

Route::post('/test', function() {
    return "test";
});