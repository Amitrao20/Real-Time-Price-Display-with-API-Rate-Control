<?php

namespace App\Services;

use App\Models\DailyApiQuota;
use Illuminate\Support\Facades\Log;

use App\Models\CryptoPrice;

class RateLimiterService
{
    private int $dailyLimit;
    private int $updateInterval; // in seconds

    public function __construct()
    {
        $this->dailyLimit = config('services.crypto.daily_limit', 3000);
        $this->updateInterval = config('services.crypto.update_interval', 60);
    }

    /**
     * Get or create today's API quota
     */
    public function getTodaysQuota(): DailyApiQuota
    {
        return DailyApiQuota::firstOrCreate(
            ['quota_date' => now()->toDateString()],
            [
                'total_calls' => 0,
                'limit' => $this->dailyLimit,
            ]
        );
    }

    /**
     * Check if API call is allowed (rate limiting logic)
     */
    public function canMakeApiCall(): bool
    {
        $quota = $this->getTodaysQuota();

        if ($quota->isLimitReached()) {
            Log::warning("Daily API limit reached", [
                'total_calls' => $quota->total_calls,
                'limit' => $quota->limit,
            ]);
            return false;
        }

        return true;
    }

    /**
     * Check if enough time has passed since last update (for 60-second update interval)
     */
    public function isUpdateDue(CryptoPrice $crypto): bool
    {
        return $crypto->cached_at->diffInSeconds(now()) >= $this->updateInterval;
    }

    /**
     * Get the configured update interval in seconds.
     */
    public function getUpdateInterval(): int
    {
        return $this->updateInterval;
    }

    /**
     * Increment API call counter
     */
    public function incrementCallCount(): void
    {
        $quota = $this->getTodaysQuota();
        $quota->increment('total_calls');

        Log::info("API call logged", [
            'total_calls' => $quota->total_calls,
            'remaining_calls' => $quota->getRemainingCalls(),
        ]);
    }

    /**
     * Get remaining API calls for today
     */
    public function getRemainingCalls(): int
    {
        $quota = $this->getTodaysQuota();
        return $quota->getRemainingCalls();
    }

    /**
     * Get total API calls made today
     */
    public function getTotalCalls(): int
    {
        $quota = $this->getTodaysQuota();
        return $quota->total_calls;
    }

    /**
     * Get API quota information
     */
    public function getQuotaInfo(): array
    {
        $quota = $this->getTodaysQuota();

        return [
            'total_calls' => $quota->total_calls,
            'remaining_calls' => $quota->getRemainingCalls(),
            'daily_limit' => $quota->limit,
            'is_limit_reached' => $quota->isLimitReached(),
        ];
    }

    /**
     * Check if enough time has passed since last update (for 60-second update interval)
     */
    public function canUpdatePrice(string $symbol): bool
    {
        $crypto = \App\Models\CryptoPrice::where('symbol', $symbol)->first();

        if (!$crypto) {
            // No price cached yet, allow update
            return true;
        }

        // Check if update interval has passed (60 seconds)
        $secondsSinceUpdate = $crypto->cached_at->diffInSeconds(now());

        return $secondsSinceUpdate >= $this->updateInterval;
    }
}
