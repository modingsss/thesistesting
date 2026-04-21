<?php
require 'vendor/autoload.php';

$dotenv = \Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

$mysqli = new mysqli(
    $_ENV['DB_HOST'],
    $_ENV['DB_USERNAME'],
    $_ENV['DB_PASSWORD'],
    $_ENV['DB_DATABASE']
);

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Manually update password_changed_at for fuckingshit@gmail.com
$email = 'fuckingshit@gmail.com';
$now = date('Y-m-d H:i:s');

$query = "UPDATE users SET password_changed_at = '$now' WHERE email = '$email'";

if ($mysqli->query($query)) {
    echo "✅ Database updated successfully!\n";
    echo "Set password_changed_at = '$now' for $email\n";
    
    // Verify
    $result = $mysqli->query("SELECT password_changed_at FROM users WHERE email = '$email'");
    $row = $result->fetch_assoc();
    echo "\nVerification:\n";
    echo "password_changed_at is now: " . $row['password_changed_at'] . "\n";
} else {
    echo "❌ Update failed: " . $mysqli->error . "\n";
}

$mysqli->close();
?>
