<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$tip = App\Models\MatkaTip::where('tip_type', 'site_settings')->first();
if ($tip) {
    $p = $tip->payload ?? [];
    $p['site_name'] = 'GOLDEN MUMBAI MORNING';
    $p['hero_word_left'] = 'GOLDEN MUMBAI';
    $p['hero_word_right'] = 'MORNING';
    $tip->title = 'Golden Mumbai Morning Site Settings';
    $tip->payload = $p;
    $tip->save();
}

$market = App\Models\MatkaMarket::where('slug', 'golden-morning')->first();
if ($market) {
    $market->name = 'GOLDEN MUMBAI MORNING';
    $market->slug = 'golden-mumbai-morning';
    $market->save();
}

echo "UPDATED_OK\n";
