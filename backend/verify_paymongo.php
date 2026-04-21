#!/usr/bin/env php
<?php

/**
 * PayMongo Integration Verification Script
 * 
 * Usage: php verify_paymongo.php
 * 
 * This script checks if PayMongo is properly configured.
 */

$envFile = __DIR__ . '/.env';

if (!file_exists($envFile)) {
    echo "❌ .env file not found\n";
    exit(1);
}

// Load .env
$env = [];
foreach (file($envFile) as $line) {
    $line = trim($line);
    if ($line && strpos($line, '=') !== false && strpos($line, '#') !== 0) {
        list($key, $value) = explode('=', $line, 2);
        $env[trim($key)] = trim($value, '"\'');
    }
}

echo "\n🔍 PayMongo Configuration Verification\n";
echo "=====================================\n\n";

// Check secret key
$secretKey = $env['PAYMONGO_SECRET_KEY'] ?? null;
if (!$secretKey || $secretKey === 'sk_test_your_secret_key_here') {
    echo "❌ PAYMONGO_SECRET_KEY: Not configured\n";
    $hasIssues = true;
} elseif (strpos($secretKey, 'sk_') === 0) {
    echo "✅ PAYMONGO_SECRET_KEY: Configured\n";
} else {
    echo "⚠️  PAYMONGO_SECRET_KEY: Invalid format (should start with 'sk_')\n";
    $hasIssues = true;
}

// Check public key
$publicKey = $env['PAYMONGO_PUBLIC_KEY'] ?? null;
if (!$publicKey || $publicKey === 'pk_test_your_public_key_here') {
    echo "❌ PAYMONGO_PUBLIC_KEY: Not configured\n";
    $hasIssues = true;
} elseif (strpos($publicKey, 'pk_') === 0) {
    echo "✅ PAYMONGO_PUBLIC_KEY: Configured\n";
} else {
    echo "⚠️  PAYMONGO_PUBLIC_KEY: Invalid format (should start with 'pk_')\n";
    $hasIssues = true;
}

// Check webhook secret
$webhookSecret = $env['PAYMONGO_WEBHOOK_SECRET'] ?? null;
if (!$webhookSecret || $webhookSecret === 'whsec_test_your_webhook_secret_here') {
    echo "❌ PAYMONGO_WEBHOOK_SECRET: Not configured\n";
    $hasIssues = true;
} else {
    echo "✅ PAYMONGO_WEBHOOK_SECRET: Configured\n";
}

// Check if PayMongoService exists
$servicePath = __DIR__ . '/app/Services/PayMongo/PayMongoService.php';
if (file_exists($servicePath)) {
    echo "✅ PayMongoService: Created at app/Services/PayMongo/PayMongoService.php\n";
} else {
    echo "❌ PayMongoService: Not found\n";
    $hasIssues = true;
}

// Check if controllers exist
$controllerPaths = [
    'MembershipApplicationController' => __DIR__ . '/app/Http/Controllers/API/MembershipApplicationController.php',
    'PayMongoWebhookController' => __DIR__ . '/app/Http/Controllers/API/PayMongoWebhookController.php',
];

echo "\nControllers:\n";
foreach ($controllerPaths as $name => $path) {
    if (file_exists($path)) {
        echo "✅ $name: Exists\n";
    } else {
        echo "❌ $name: Not found\n";
        $hasIssues = true;
    }
}

// Check if migration exists
$migrationPattern = __DIR__ . '/database/migrations/*paymongo*.php';
$migrations = glob($migrationPattern);
echo "\nDatabase:\n";
if (!empty($migrations)) {
    echo "✅ PayMongo Migration: Found (" . basename($migrations[0]) . ")\n";
} else {
    echo "❌ PayMongo Migration: Not found\n";
    $hasIssues = true;
}

echo "\n";
if (!isset($hasIssues)) {
    echo "✅ All checks passed! PayMongo is ready for setup.\n";
    echo "\n📝 Next steps:\n";
    echo "   1. Get test API keys from PayMongo Dashboard\n";
    echo "   2. Update PAYMONGO_SECRET_KEY, PAYMONGO_PUBLIC_KEY, PAYMONGO_WEBHOOK_SECRET in .env\n";
    echo "   3. Register webhook in PayMongo Dashboard: /api/webhooks/paymongo/checkout-completed\n";
    echo "   4. Test with sandbox cards\n";
} else {
    echo "⚠️  Some configuration issues found. See above.\n";
}

echo "\n📚 Documentation: See PAYMONGO_SETUP.md\n\n";
