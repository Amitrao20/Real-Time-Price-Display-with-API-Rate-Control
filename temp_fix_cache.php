<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\CryptoPrice;
use Carbon\Carbon;

$p = CryptoPrice::where('symbol', 'BTCUSDT')->first();
if ($p) {
    $p->cached_at = Carbon::now()->subMinutes(2);
    $p->save();
    echo "updated cached_at\n";
} else {
    echo "no record\n";
}
