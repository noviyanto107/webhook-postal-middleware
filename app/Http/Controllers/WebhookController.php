<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\WebhookLog;

class WebhookController extends Controller
{
    public function handle(Request $request)
    {
        try {
            // Extract data dari payload Postal
            $payload = $request->all();

            Log::info('Webhook received from Postal:', $request->all());

            WebhookLog::create([
                'id_message' => $payload['message']['id'] ?? null,
                'token' => $payload['message']['token'] ?? null,
                'direction' => $payload['message']['direction'] ?? null,
                'message_id' => $payload['message']['message_id'] ?? null,
                'to' => $payload['message']['to'] ?? null,
                'from' => $payload['message']['from'] ?? null,
                'subject' => $payload['message']['subject'] ?? null,
                'timestamp_message' => $payload['message']['timestamp'] ?? null,
                'spam_status' => $payload['message']['spam_status'] ?? null,
                'tag' => $payload['message']['tag'] ?? null,
                'status' => $payload['status'] ?? null,
                'details' => $payload['details'] ?? null,
                'output' => $payload['output'] ?? null,
                'sent_with_ssl' => $payload['sent_with_ssl'] ?? false,
                'timestamp_status' => $payload['timestamp'] ?? null,
                'time' => $payload['time'] ?? null,
                'payload' => $payload,
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Webhook received and logged successfully.'
            ], 200);
        } catch (\Exception $e) {
                Log::error('Webhook error:', ['error' => $e->getMessage()]);
                return response()->json([
                    'status' => 'error',
                    'message' => $e->getMessage()
                ], 500);
        }
    }
}