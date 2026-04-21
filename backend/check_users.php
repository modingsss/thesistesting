<?php

require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Http\Kernel::class);

$users = \Illuminate\Support\Facades\DB::table('users')
    ->select('id', 'email', 'role')
    ->get();

echo "\n=== Current User Roles ===\n";
foreach ($users as $user) {
    echo "ID: {$user->id} | Email: {$user->email} | Role: {$user->role}\n";
}
