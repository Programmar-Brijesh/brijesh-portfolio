<?php

use App\Http\Controllers\Api\PortfolioChatController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::post('/portfolio-chat', [PortfolioChatController::class, 'chat'])
    ->middleware('throttle:20,1')
    ->name('api.portfolio-chat');
