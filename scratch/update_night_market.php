<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$night = App\Models\MatkaMarket::whereIn('slug', ['golden-night', 'golden-mumbai-night'])->first();
if ($night) {
    $night->name = 'GOLDEN MUMBAI NIGHT';
    $night->slug = 'golden-mumbai-night';
    $night->open_time = '09:00 PM';
    $night->close_time = '11:00 PM';
    $night->is_highlighted = true;
    $night->sort_order = 2;
    $night->save();
}

echo "NIGHT_UPDATED_OK\n";
