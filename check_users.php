<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$users = \DB::select('SELECT name, email, is_admin FROM users');

if (empty($users)) {
    echo "No users found in the database.\n";
    exit(1);
}

echo "Users in the database:\n";
foreach ($users as $user) {
    echo 'Name: ' . $user->name . ' | Email: ' . $user->email . ' | Is Admin: ' . ($user->is_admin ? 'Yes' : 'No') . "\n";
}
