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

// Update fuckingshit@gmail.com to have 'employee' as primary role
$email = 'fuckingshit@gmail.com';
$query = "UPDATE users SET role = 'employee' WHERE email = '$email'";

if ($mysqli->query($query)) {
    echo "✅ Updated primary role to 'employee' for $email\n";
    
    // Verify
    $result = $mysqli->query("SELECT id, email, role FROM users WHERE email = '$email'");
    $row = $result->fetch_assoc();
    echo "\nVerification:\n";
    echo "ID: {$row['id']}\n";
    echo "Email: {$row['email']}\n";
    echo "Primary Role: {$row['role']}\n";
} else {
    echo "❌ Update failed: " . $mysqli->error . "\n";
}

$mysqli->close();
?>
