<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApiCallLog extends Model
{
    protected $fillable = [
        'symbol',
        'status',
        'response',
        'error_message',
        'response_time_ms',
        'api_date',
    ];

    protected $casts = [
        'api_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
