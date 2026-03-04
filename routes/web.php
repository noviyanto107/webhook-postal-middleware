<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebhookDestinationController;

Route::get('/', function () {
    return view('welcome');
});