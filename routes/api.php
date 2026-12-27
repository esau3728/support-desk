<?php

use App\Http\Controllers\Api\IncomingMessageController;
use App\Http\Controllers\Api\TicketController;
use App\Http\Middleware\VerifyWebhookSignature;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', 'throttle:api'])->group(function () {
    Route::get('tickets', [TicketController::class, 'index'])->middleware('abilities:tickets:read');
    Route::post('tickets', [TicketController::class, 'store'])->middleware('abilities:tickets:write');
});

Route::post('webhooks/messages', IncomingMessageController::class)
    ->middleware(['throttle:webhook', VerifyWebhookSignature::class]);
