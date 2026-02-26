<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ForwardWebhook implements ShouldQueue
{
    use Queueable;

    protected $payload;
    protected $webhookurl;

    /**
     * Create a new job instance.
     */
    public function __construct(array $payload, string $webhookurl)
    {
        $this->payload = $payload;
        $this->webhookurl = $webhookurl;
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        $maxRetry = 3;
        $retryCount = 0;

        while ($retryCount < $maxRetry) {
            try {
                // Lakukan POST request ke webhook_url
                $response = Http::timeout(10)->post($this->webhookurl, $this->payload);

                if ($response->successful()) {
                    Log::info('Webhook forward successfully', ['to' => $this->webhookurl, 'status' => $response->status()]);
                    return;
                } else {
                    Log::warning('Failed to forward webhook, retrying ...', ['status' => $response->status()]);
                }
            } catch (\Exception $e) {
                Log::error('Error forwarding webhook, retrying ...', ['error' => $e->getMessage()]);
            }

            $retryCount++;
            // delay 15 seconds for each retry attempt
            Log::info("Retry attempt {$retryCount} - Sleeping for 15 seconds");
            sleep(15);
        }

        Log::error("Failed to forward webhook after {$maxRetry} attempts", ['to' => $this->webhookurl]);

        // Throw an exception so the job is marked as failed and moved to failed_jobs table
        throw new \Exception("Failed to forward webhook to {$this->webhookurl} after {$maxRetry} attempts.");
    }
}