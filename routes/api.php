<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebhookController;
use App\Http\Controllers\SenderWebhookController;

Route::post('/webhook', [WebhookController::class, 'handle']);

Route::apiResource('sender-webhooks', SenderWebhookController::class);
