<?php

namespace App\Services;

use App\Models\CryptoPrice;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class PriceUpdateService
{
    private CryptoApiService $apiService;
    private RateLimiterService $rateLimiter;

    public function __construct(
        CryptoApiService $apiService,
        RateLimiterService $rateLimiter
    ) {
        $this->apiService = $apiService;
        $this->rateLimiter = $rateLimiter;
    }

    /**
     * Update crypto price with rate limiting
     * This ensures only one API call per 60 seconds, even with heavy traffic
     */
    public function updatePriceWithRateLimit(string $symbol): array
    {
        $crypto = CryptoPrice::where('symbol', $symbol)->first();

        if ($crypto && !$this->rateLimiter->isUpdateDue($crypto)) {
            return [
                'success' => true,
                'message' => 'Using cached data (update interval not reached)',
                'data' => $this->formatCryptoData($crypto),
                'quota' => $this->rateLimiter->getQuotaInfo(),
                'from_cache' => true,
            ];
        }

        if (!$this->rateLimiter->canMakeApiCall()) {
            Log::warning("Cannot make API call, daily limit reached", ['symbol' => $symbol]);

            if ($crypto) {
                return [
                    'success' => true,
                    'message' => 'Daily API limit reached, using cached data',
                    'data' => $this->formatCryptoData($crypto),
                    'quota' => $this->rateLimiter->getQuotaInfo(),
                    'from_cache' => true,
                ];
            }

            return [
                'success' => false,
                'message' => 'Daily API limit reached and no cached data available',
                'data' => null,
                'quota' => $this->rateLimiter->getQuotaInfo(),
            ];
        }

        $lockKey = "crypto_price_update_{$symbol}";
        $lockTimeout = $this->rateLimiter->getUpdateInterval() + 10;
        $lock = Cache::lock($lockKey, $lockTimeout);
        $acquiredLock = $lock->get();

        if (!$acquiredLock) {
            if ($crypto) {
                return [
                    'success' => true,
                    'message' => 'Another update is in progress, using cached data',
                    'data' => $this->formatCryptoData($crypto),
                    'quota' => $this->rateLimiter->getQuotaInfo(),
                    'from_cache' => true,
                ];
            }

            return [
                'success' => false,
                'message' => 'Another update is already in progress and no cached data is available',
                'data' => null,
                'quota' => $this->rateLimiter->getQuotaInfo(),
            ];
        }

        try {
            $crypto = CryptoPrice::where('symbol', $symbol)->first();

            if ($crypto && !$this->rateLimiter->isUpdateDue($crypto)) {
                return [
                    'success' => true,
                    'message' => 'Using cached data (another process already updated)',
                    'data' => $this->formatCryptoData($crypto),
                    'quota' => $this->rateLimiter->getQuotaInfo(),
                    'from_cache' => true,
                ];
            }

            if (!$this->rateLimiter->canMakeApiCall()) {
                Log::warning("Cannot make API call, daily limit reached", ['symbol' => $symbol]);

                if ($crypto) {
                    return [
                        'success' => true,
                        'message' => 'Daily API limit reached, using cached data',
                        'data' => $this->formatCryptoData($crypto),
                        'quota' => $this->rateLimiter->getQuotaInfo(),
                        'from_cache' => true,
                    ];
                }

                return [
                    'success' => false,
                    'message' => 'Daily API limit reached and no cached data available',
                    'data' => null,
                    'quota' => $this->rateLimiter->getQuotaInfo(),
                ];
            }

            $updatedCrypto = $this->apiService->fetchAndCachePrice($symbol);

            if ($updatedCrypto) {
                $this->rateLimiter->incrementCallCount();

                return [
                    'success' => true,
                    'message' => 'Price updated from API',
                    'data' => $this->formatCryptoData($updatedCrypto),
                    'quota' => $this->rateLimiter->getQuotaInfo(),
                    'from_cache' => false,
                ];
            }

            if ($crypto) {
                return [
                    'success' => true,
                    'message' => 'Failed to fetch from API, using cached data',
                    'data' => $this->formatCryptoData($crypto),
                    'quota' => $this->rateLimiter->getQuotaInfo(),
                    'from_cache' => true,
                ];
            }

            return [
                'success' => false,
                'message' => 'Unable to fetch price and no cached data is available',
                'data' => null,
                'quota' => $this->rateLimiter->getQuotaInfo(),
            ];
        } finally {
            $lock->release();
        }
    }

    /**
     * Get current price with quota info (no API call)
     */
    public function getCurrentPrice(string $symbol): array
    {
        $crypto = CryptoPrice::where('symbol', $symbol)->first();

        if (!$crypto) {
            return [
                'success' => false,
                'message' => 'No data available',
                'data' => null,
                'quota' => $this->rateLimiter->getQuotaInfo(),
            ];
        }

        return [
            'success' => true,
            'message' => 'Current cached price',
            'data' => $this->formatCryptoData($crypto),
            'quota' => $this->rateLimiter->getQuotaInfo(),
        ];
    }

    /**
     * Format crypto data for response
     */
    private function formatCryptoData(CryptoPrice $crypto): array
    {
        return [
            'symbol' => $crypto->symbol,
            'bid_price' => $crypto->bid_price,
            'bid_qty' => $crypto->bid_qty,
            'ask_price' => $crypto->ask_price,
            'ask_qty' => $crypto->ask_qty,
            'last_updated' => $crypto->getFormattedLastUpdated(),
            'cached_at' => $crypto->cached_at->toDateTimeString(),
        ];
    }
}
