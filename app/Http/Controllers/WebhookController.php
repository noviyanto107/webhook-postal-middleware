<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use App\Models\WebhookLog;
use App\Models\WebhookDestination;
use Carbon\Carbon;

class WebhookController extends Controller
{
    public function handle(Request $request)
    {
        try {
            // Extract data dari payload Postal
            $payload = $request->all();

            Log::info('Webhook received from Postal:', $request->all());

            // Konversi timestamp
            $messageTimestamp = isset($payload['message']['timestamp']) 
                ? Carbon::createFromTimestamp($payload['message']['timestamp'])->format('Y-m-d H:i:s')
                : null;
            
            $responseTimestamp = isset($payload['timestamp'])
                ? Carbon::createFromTimestamp($payload['timestamp'])->format('Y-m-d H:i:s')
                : null;
            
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

            // Ambil sender email dari payload
            $senderEmail = $payload['message']['from'] ?? null;

            if ($senderEmail) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Sender email tidak ditemukan dalam payload.'
                ], 400);
            }
            
            // Cari destination berdasarkan sender email
            $destinations = WebhookDestination::where('sender_email', $senderEmail)
                ->where('is_active', true)
                ->first();

            if ($destinations) {
                // Kirim webhook payload ke destination
                $this->forwardWebhook($payload, $destinations);

                Log::info("Webhook forwarded to: {$destinations->target_url} for sender {$senderEmail}");

                return response()->json([
                    'status' => 'success',
                    'message' => 'Webhook received, logged, and forwarded successfully.',
                    'forwarded_to' => $destinations->target_url,
                    'sender_email' => $senderEmail,
                ], 200);
            }else {
                Log::info("No webhook destination found for sender: {$senderEmail}");

                return response()->json([
                    'status' => 'success',
                    'message' => 'Webhook received but no destination configured',
                    'sender' => $senderEmail,
                    'forwarded' => false
                ], 200);
            }

        } catch (\Exception $e) {
                Log::error('Webhook error:', ['error' => $e->getMessage()]);
                return response()->json([
                    'status' => 'error',
                    'message' => $e->getMessage()
                ], 500);
        }
    }

    /**
     * Mengirim webhook ke destination dengan retry logic
     */
    private function forwardWebhook($payload, $destination)
    {
        $maxRetries = 3;
        $retryCount = 0;

        while ($retryCount < $maxRetries) {
            try {
                $response = Http::timeout(10)->post($destination->target_url, [
                    'payload' => $payload,
                    'forwarded_from' => config('app.name'),
                    'timestamp' => now()->toIso8601String(),
                    'secret_key' => $destination->secret_key, // Untuk validasi di sisi penerima
                ]);

                if ($response->successful()) {
                    Log::info("Webhook successfully forwarded", [
                        'destination' => $destination->target_url,
                        'sender' => $payload['message']['from'],
                        'response_code' => $response->status()
                    ]);
                    return true;
                } else {
                    Log::warning("Webhook forward failed with status code", [
                        'destination' => $destination->target_url,
                        'status' => $response->status(),
                        'retry' => $retryCount + 1
                    ]);
                }
            } catch (\Exception $e) {
                Log::error("Error forwarding webhook (attempt " . ($retryCount + 1) . ")", [
                    'destination' => $destination->target_url,
                    'error' => $e->getMessage()
                ]);
            }

            $retryCount++;
            if ($retryCount < $maxRetries) {
                // Tunggu sebelum retry (exponential backoff)
                sleep(pow(2, $retryCount));
            }
        }

        Log::error("Failed to forward webhook after {$maxRetries} attempts", [
            'destination' => $destination->target_url,
            'sender' => $payload['message']['from']
        ]);

        return false;
    }
}