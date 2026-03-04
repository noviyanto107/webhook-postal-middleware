<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use App\Models\WebhookLog;
use App\Models\SenderWebhook;
use App\Jobs\ForwardWebhook;

class WebhookController extends Controller
{
    public function handle(Request $request)
    {
        try {
            // Extract data dari payload Postal
            $root = $request->all();

            // Ambil data payload dan message
            $payload = data_get($root, 'payload', []);
            $message = data_get($payload, 'message', []);

            // Ambil data dari message dan payload
            $id_message = data_get($message, 'id');
            $token = data_get($message, 'token');
            $direction = data_get($message, 'direction');
            $message_id = data_get($message, 'message_id');
            $to = data_get($message, 'to');
            $from = data_get($message, 'from');
            $subject = data_get($message, 'subject');
            $timestamp_message = data_get($message, 'timestamp');
            $spam_status = data_get($message, 'spam_status');
            $tag = data_get($message, 'tag');


            $status = data_get($payload, 'status');
            $details = data_get($payload, 'details');
            $output = data_get($payload, 'output');
            $sent_with_ssl = (bool) data_get($payload, 'sent_with_ssl', false); // Default false jika null
            $timestamp_status = data_get($payload, 'timestamp');
            $time = data_get($payload, 'time');

            // Log untuk melihat payload yang diterima
            Log::info('Webhook received from Postal:', $request->all());

            // Simpan ke Database webhook_logs
            WebhookLog::create([
                'id_message' => $id_message,
                'token' => $token,
                'direction' => $direction,
                'message_id' => $message_id,
                'to' => $to,
                'from' => $from,
                'subject' => $subject,
                'timestamp_message' => $timestamp_message,
                'spam_status' => $spam_status,
                'tag' => $tag,
                'status' => $status,
                'details' => $details,
                'output' => $output,
                'sent_with_ssl' => $sent_with_ssl,
                'timestamp_status' => $timestamp_status,
                'time' => $time,
                'payload' => $root,
            ]);

            // Lookup mapping sender -> webhook_url
            $mapping = SenderWebhook::where('sender', $from)
                ->where('is_active', true)
                ->first();
            
            // Forward hanya jika sender terdaftar di mapping
            if ($mapping) {
                // Dispatch job untuk forward payload ke webhook client
                ForwardWebhook::dispatch($root, $mapping->webhook_url, $mapping->timeout);

                Log::info('Forward result', [
                    'from' => $from,
                    'to' => $mapping->webhook_url,
                    'status' => 'Job dispatched to forward webhook'
                ]);
            } else {
                Log::info('No forwarding mapping for sender', ['from' => $from]);
            }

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