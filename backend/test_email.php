<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Config;

// Display current config
echo "=== Current Mail Configuration ===\n";
echo "MAIL_MAILER: " . Config::get('mail.default') . "\n";
echo "MAIL_HOST: " . Config::get('mail.mailers.smtp.host') . "\n";
echo "MAIL_FROM_ADDRESS: " . Config::get('mail.from.address') . "\n";
echo "MAIL_USERNAME: " . Config::get('mail.mailers.smtp.username') . "\n";
echo "=================================\n\n";

try {
    // Override the from address to match the SMTP username
    Mail::raw('Test email from CombatPro - verifying email configuration works.', function($message) {
        $smtpUsername = Config::get('mail.mailers.smtp.username');
        $message->from($smtpUsername, 'Combat Sports Platform')
                ->to('jorzenmavi@gmail.com')
                ->subject('CombatPro - Email Test');
    });
    echo "Email sent successfully to jorzenmavi@gmail.com!\n";
    echo "Check your inbox (and spam folder).\n";
} catch (Exception $e) {
    echo "ERROR sending email: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n";
}
