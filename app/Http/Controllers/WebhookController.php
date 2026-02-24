<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use App\Models\WebhookLog;
use App\Models\SenderWebhook;

class WebhookController extends Controller
{
    public function handle(Request $request)
    {
        try {
            // Extract data dari payload Postal
            $root = $request->all();

            // Ambil data dari payload dan perbaiki pengaksesannya
            $message = data_get($root, 'payload.message', []);
            $status = data_get($root, 'payload.status');
            $details = data_get($root, 'payload.details');
            $output = data_get($root, 'payload.output');
            $sent_with_ssl = (bool) data_get($root, 'payload.sent_with_ssl', false); // Default false jika null
            $timestamp_status = data_get($root, 'payload.timestamp');
            $time = data_get($root, 'payload.time');

            Log::info('Webhook received from Postal:', $request->all());

            // Simpan ke Database webhook_logs
            WebhookLog::create([
                'id_message' => data_get($message, 'id'),
                'token' => data_get($message, 'token'),
                'direction' => data_get($message, 'direction'),
                'message_id' => data_get($message, 'message_id'),
                'to' => data_get($message, 'to'),
                'from' => data_get($message, 'from'),
                'subject' => data_get($message, 'subject'),
                'timestamp_message' => data_get($message, 'timestamp'),
                'spam_status' => data_get($message, 'spam_status'),
                'tag' => data_get($message, 'tag'),
                
                'status' => $status,
                'details' => $details,
                'output' => $output,
                'sent_with_ssl' => $sent_with_ssl,
                'timestamp_status' => $timestamp_status,
                'time' => $time,
                
                'payload' => $root,  // Payload lengkap dari postal
            ]);

            // Lookup mapping sender -> webhook_url
            $from = data_get($root, 'payload.message.from');
            $mapping = SenderWebhook::where('sender', $from)
                ->where('is_active', true)
                ->first();

            // Forward hanya jika sender terdaftar di mapping
            if ($mapping) {
                // Verifikasi server tujuan dengan permintaan HEAD terlebih dahulu
                $response = Http::head($mapping->webhook_url);

                if ($response->successful()) {
                    $resp = Http::timeout($mapping->timeout)
                    ->retry(3, 1000)
                    ->acceptJson()
                    ->asJson()
                    ->post($mapping->webhook_url, $root);

                    Log::info('Forward result', [
                        'from' => $from,
                        'target' => $mapping->webhook_url,
                        'status' => $resp->status(),
                    ]);
                } else {
                    // Jika server webhook url tujuan tidak merespons atau ada masalah
                    Log::error('Webhook URL is not reachable', [
                        'from' => $from,
                        'target' => $mapping->webhook_url,
                        'status' => $response->status(),
                    ]);
                }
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