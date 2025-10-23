<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Test session
session(['test_key' => 'test_value']);
$value = session('test_key');

echo "Session test: " . ($value === 'test_value' ? 'SUCCESS' : 'FAILED') . "\n";

echo "Session ID: " . session()->getId() . "\n";

echo "Session driver: " . config('session.driver') . "\n";

echo "Session table exists: " . (\Illuminate\Support\Facades\Schema::hasTable('sessions') ? 'YES' : 'NO') . "\n";
