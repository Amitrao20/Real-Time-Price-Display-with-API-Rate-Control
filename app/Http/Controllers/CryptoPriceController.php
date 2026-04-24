<?php

namespace App\Http\Controllers;

use App\Jobs\UpdateCryptoPriceJob;
use App\Services\PriceUpdateService;
use App\Services\RateLimiterService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CryptoPriceController extends Controller
{
    private PriceUpdateService $priceUpdateService;
    private RateLimiterService $rateLimiter;

    public function __construct(
        PriceUpdateService $priceUpdateService,
        RateLimiterService $rateLimiter
    ) {
        $this->priceUpdateService = $priceUpdateService;
        $this->rateLimiter = $rateLimiter;
    }

    /**
     * Main page showing crypto prices
     */
    public function index()
    {
        return view('crypto.index');
    }

    /**
     
     */
    public function getPrice(Request $request): JsonResponse
    {
        $symbol = $request->query('symbol', 'BTCUSDT');

        Log::info("Price request received", ['symbol' => $symbol]);

        // Get price with rate limiting (this handles both cached and fresh data)
        $result = $this->priceUpdateService->updatePriceWithRateLimit($symbol);

        return response()->json($result);
    }

    /**
     * API endpoint to get current price without updating
     */
    public function getCurrentPrice(Request $request): JsonResponse
    {
        $symbol = $request->query('symbol', 'BTCUSDT');

        // Get cached price only, no API call
        $result = $this->priceUpdateService->getCurrentPrice($symbol);

        return response()->json($result);
    }

   
    public function getQuota(): JsonResponse
    {
        $quota = $this->rateLimiter->getQuotaInfo();

        return response()->json([
            'success' => true,
            'quota' => $quota,
        ]);
    }

    
    public function scheduleUpdate(string $symbol): void
    {
        Log::info("Scheduling price update for {$symbol}");

        // Dispatch job to queue
        UpdateCryptoPriceJob::dispatch($symbol);
    }

   
    
}
