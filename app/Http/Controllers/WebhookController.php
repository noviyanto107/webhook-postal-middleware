<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    public function handle(Request $request)
    {
        Log::info('Webhook received:', $request->all());

        return response()->json([
            'status' => 'success',
            'message' => 'Webhook received'
        ]);
    }
}