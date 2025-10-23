<?php

use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Route;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';

$kernel = $app->make(Illine\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Test session
Session::put('test_key', 'test_value');
$value = Session::get('test_key');

echo "Session test: " . ($value === 'test_value' ? 'SUCCESS' : 'FAILED') . "\n";
