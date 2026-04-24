<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('api_call_logs', function (Blueprint $table) {
            $table->id();
            $table->string('symbol'); // e.g., BTCUSDT
            $table->enum('status', ['success', 'failed', 'error'])->default('success');
            $table->text('response')->nullable(); // API response data
            $table->text('error_message')->nullable(); // Error message if failed
            $table->integer('response_time_ms')->nullable(); // Response time in milliseconds
            $table->date('api_date')->useCurrent(); // Date for daily call tracking
            $table->timestamps();
            
            $table->index('api_date');
            $table->index('symbol');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('api_call_logs');
    }
};
