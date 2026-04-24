<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CryptoPrice extends Model
{
    protected $fillable = [
        'symbol',
        'bid_price',
        'bid_qty',
        'ask_price',
        'ask_qty',
        'api_timestamp',
        'cached_at',
    ];

    protected $casts = [
        'bid_price' => 'decimal:8',
        'bid_qty' => 'decimal:8',
        'ask_price' => 'decimal:8',
        'ask_qty' => 'decimal:8',
        'api_timestamp' => 'integer',
        'cached_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the formatted last updated time
     */
    public function getFormattedLastUpdated(): string
    {
        return $this->cached_at->format('H:i:s');
    }

    /**
     * Get the API response time
     */
    public function getApiTime(): string
    {
        return date('H:i:s', $this->api_timestamp / 1000);
    }
}
