<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\CryptoPrice;

$p = CryptoPrice::where('symbol', 'BTCUSDT')->first();
if ($p) {
    echo "cached_at: {$p->cached_at}\n";
    echo "updated_at: {$p->updated_at}\n";
    echo "created_at: {$p->created_at}\n";
} else {
    echo "no record\n";
}
