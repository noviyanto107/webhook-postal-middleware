<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebhookDestinationController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('webhook-destinations', WebhookDestinationController::class);
Route::post('webhook-destinations/{webhookDestination}/regenerate-secret', [WebhookDestinationController::class, 'regenerateSecret'])->name('webhook-destinations.regenerate-secret');