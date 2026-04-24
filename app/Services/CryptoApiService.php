<?php

namespace App\Services;

use App\Models\ApiCallLog;
use App\Models\CryptoPrice;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CryptoApiService
{
    private string $apiUrl;
    private string $apiToken;

    public function __construct()
    {
        $this->apiUrl = config('services.crypto.api_url');
        $this->apiToken = config('services.crypto.api_token');
    }

    /**
     * Fetch crypto price from API and cache it
     */
    public function fetchAndCachePrice(string $symbol): ?CryptoPrice
    {
        try {
            $startTime = microtime(true);

            // Make API call
            $response = Http::asForm()
                ->withHeaders([
                    'token' => $this->apiToken,
                ])
                ->post($this->apiUrl, [
                    'symbol' => $symbol,
                ]);

            $endTime = microtime(true);
            $responseTimeMs = intval(($endTime - $startTime) * 1000);

            if (!$response->successful()) {
                $this->logApiCall($symbol, 'failed', null, 'HTTP Error: ' . $response->status(), $responseTimeMs);
                Log::warning("API call failed for {$symbol}", ['status' => $response->status()]);
                return null;
            }

            $data = $response->json();

            if (!isset($data['status']) || $data['status'] != 1) {
                $errorMessage = $data['message'] ?? 'Unknown error';
                $this->logApiCall($symbol, 'error', json_encode($data), $errorMessage, $responseTimeMs);
                Log::warning("API returned error for {$symbol}", ['message' => $errorMessage]);
                return null;
            }

            // Extract price data
            $priceData = $data['data'];

            // Update or create price record
            $crypto = CryptoPrice::updateOrCreate(
                ['symbol' => $symbol],
                [
                    'bid_price' => $priceData['bidPrice'],
                    'bid_qty' => $priceData['bidQty'],
                    'ask_price' => $priceData['askPrice'],
                    'ask_qty' => $priceData['askQty'],
                    'api_timestamp' => $priceData['time'],
                    'cached_at' => now()->toDateTimeString(),
                ]
            );

            // Log successful API call
            $this->logApiCall($symbol, 'success', json_encode($priceData), null, $responseTimeMs);

            Log::info("Successfully cached price for {$symbol}");

            return $crypto;

        } catch (\Exception $e) {
            $this->logApiCall($symbol, 'error', null, $e->getMessage());
            Log::error("Exception during API call for {$symbol}", ['exception' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Get cached price or fetch fresh one if needed
     */
    public function getPriceWithFallback(string $symbol): ?CryptoPrice
    {
        // First try to get cached price
        $crypto = CryptoPrice::where('symbol', $symbol)->first();

        if (!$crypto) {
            // No cache exists, try to fetch from API
            return $this->fetchAndCachePrice($symbol);
        }

        return $crypto;
    }

    /**
     * Log API call to database
     */
    private function logApiCall(
        string $symbol,
        string $status,
        ?string $response = null,
        ?string $errorMessage = null,
        ?int $responseTimeMs = null
    ): void {
        try {
            ApiCallLog::create([
                'symbol' => $symbol,
                'status' => $status,
                'response' => $response,
                'error_message' => $errorMessage,
                'response_time_ms' => $responseTimeMs,
                'api_date' => now()->toDateString(),
            ]);
        } catch (\Exception $e) {
            Log::error("Failed to log API call", ['exception' => $e->getMessage()]);
        }
    }
}
