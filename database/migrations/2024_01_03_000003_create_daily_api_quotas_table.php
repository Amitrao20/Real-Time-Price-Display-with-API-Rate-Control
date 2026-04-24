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
        Schema::create('daily_api_quotas', function (Blueprint $table) {
            $table->id();
            $table->date('quota_date')->unique(); // Date for tracking
            $table->integer('total_calls')->default(0); // Total API calls made today
            $table->integer('limit')->default(3000); // Daily API limit
            $table->timestamps();
            
            $table->index('quota_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_api_quotas');
    }
};
