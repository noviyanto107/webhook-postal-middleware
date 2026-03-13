<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebhookController;
use App\Http\Controllers\SenderWebhookController;
use App\Http\Controllers\AuthController;

// Endpoint tanpa auth (untuk webhook masuk dari postal)
Route::post('/webhook', [WebhookController::class, 'handle']);

// Routes auth (login /logout)
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('api.auth')->post('/logout', [AuthController::class, 'logout']);

// Routes sender-webhooks dengan auth
Route::middleware('api.auth')->group(function () {
    Route::apiResource('sender-webhooks', SenderWebhookController::class);
});

