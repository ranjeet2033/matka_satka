<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$admin = App\Models\User::whereIn('role', ['admin', 'superadmin'])->first();
if (!$admin) {
    $admin = App\Models\User::create([
        'name' => 'Golden Morning Admin',
        'username' => 'gmadmin',
        'email' => 'admin@goldenmorning.in',
        'password' => Illuminate\Support\Facades\Hash::make('Admin@12345'),
        'role' => 'superadmin',
        'status' => 'active',
        'coins' => 50000,
    ]);
} else {
    $admin->password = Illuminate\Support\Facades\Hash::make('Admin@12345');
    $admin->status = 'active';
    $admin->save();
}

$cust = App\Models\User::where('email', 'player@goldenmorning.in')->first();
if (!$cust) {
    $cust = App\Models\User::create([
        'name' => 'Demo Player',
        'username' => 'demoplayer',
        'email' => 'player@goldenmorning.in',
        'password' => Illuminate\Support\Facades\Hash::make('Player@12345'),
        'role' => 'user',
        'status' => 'active',
        'coins' => 10000,
    ]);
} else {
    $cust->password = Illuminate\Support\Facades\Hash::make('Player@12345');
    $cust->coins = max(10000, (float) $cust->coins);
    $cust->status = 'active';
    $cust->save();
}

echo "ADMIN_EMAIL=" . $admin->email . PHP_EOL;
echo "ADMIN_ROLE=" . $admin->role . PHP_EOL;
echo "CUSTOMER_EMAIL=" . $cust->email . PHP_EOL;
echo "CUSTOMER_USERNAME=" . $cust->username . PHP_EOL;
echo "CUSTOMER_COINS=" . $cust->coins . PHP_EOL;
