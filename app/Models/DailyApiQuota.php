<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyApiQuota extends Model
{
    protected $fillable = [
        'quota_date',
        'total_calls',
        'limit',
    ];

    protected $casts = [
        'quota_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the remaining API calls for today
     */
    public function getRemainingCalls(): int
    {
        return max(0, $this->limit - $this->total_calls);
    }

    /**
     * Check if API limit is reached
     */
    public function isLimitReached(): bool
    {
        return $this->total_calls >= $this->limit;
    }
}
