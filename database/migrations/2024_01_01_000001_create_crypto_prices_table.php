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
        Schema::create('crypto_prices', function (Blueprint $table) {
            $table->id();
            $table->string('symbol')->unique(); // e.g., BTCUSDT
            $table->decimal('bid_price', 18, 8);
            $table->decimal('bid_qty', 18, 8);
            $table->decimal('ask_price', 18, 8);
            $table->decimal('ask_qty', 18, 8);
            $table->bigInteger('api_timestamp'); // Timestamp from API
            $table->timestamp('cached_at')->useCurrent(); // When data was cached
            $table->timestamps();
            
            $table->index('updated_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('crypto_prices');
    }
};
