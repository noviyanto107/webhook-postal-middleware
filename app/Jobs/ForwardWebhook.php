<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ForwardWebhook implements ShouldQueue
{
    use Queueable;

    public $tries = 3; // Total percobaan
    public $backoff = 15; // Delay antar retry dalam detik

    protected $payload;
    protected $webhookurl;
    protected $timeout;

    /**
     * Create a new job instance.
     */
    public function __construct(array $payload, string $webhookurl, int $timeout)
    {
        $this->payload = $payload;
        $this->webhookurl = $webhookurl;
        $this->timeout = $timeout;
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        $response = Http::timeout($this->timeout)->post($this->webhookurl, $this->payload);

        if (!$response->successful()) {
            Log::warning('Webhook failed, will retry ...', [
                'url' => $this->webhookurl,
                'status' => $response->status(),
            ]);

            // Throw exception supaya Laravel retry otomatis
            throw new \Exception('Failed to forward webhook, status: ' . $response->status());
        }

        Log::info('Webhook forwarded successfully', [
            'url' => $this->webhookurl,
            'status' => $response->status(),
        ]);
    }

    public function failed(\Throwable $exception)
    {
        Log::error('Webhook permanentry failed after retries', [
            'url' => $this->webhookurl,
            'error' => $exception->getMessage(),
        ]);
    }
}