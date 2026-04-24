<?php

namespace App\Jobs;

use App\Services\PriceUpdateService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class UpdateCryptoPriceJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private string $symbol;

    /**
     * Create a new job instance.
     */
    public function __construct(string $symbol)
    {
        $this->symbol = $symbol;
    }

    /**
     * Execute the job.
     */
    public function handle(PriceUpdateService $priceUpdateService): void
    {
        Log::info("Starting price update job for {$this->symbol}");

        $result = $priceUpdateService->updatePriceWithRateLimit($this->symbol);

        if ($result['success']) {
            Log::info("Price updated successfully for {$this->symbol}", [
                'data' => $result['data'],
                'quota' => $result['quota'],
            ]);
        } else {
            Log::warning("Price update failed for {$this->symbol}", [
                'message' => $result['message'],
                'quota' => $result['quota'],
            ]);
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error("Job failed for symbol {$this->symbol}", [
            'exception' => $exception->getMessage(),
        ]);
    }
}
