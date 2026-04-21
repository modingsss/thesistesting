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

// Check the user we've been testing with
$email = 'jose@gmail.com'; // Change this to check different accounts

$result = $mysqli->query("SELECT id, email, role, password_changed_at, is_admin FROM users WHERE email = '$email'");

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "✅ User Found\n";
        echo "ID: {$row['id']}\n";
        echo "Email: {$row['email']}\n";
        echo "Role: {$row['role']}\n";
        echo "Is Admin: {$row['is_admin']}\n";
        echo "Password Changed At: " . ($row['password_changed_at'] ? $row['password_changed_at'] : "NULL (not changed yet)") . "\n";
    }
} else {
    echo "❌ User with email '$email' not found\n\n";
    echo "=== ALL USERS IN DATABASE ===\n";
    $allUsers = $mysqli->query("SELECT id, email, role, is_admin, password_changed_at FROM users ORDER BY id DESC");
    if ($allUsers->num_rows > 0) {
        echo "Total users: " . $allUsers->num_rows . "\n\n";
        while ($row = $allUsers->fetch_assoc()) {
            echo "Email: {$row['email']}\n";
            echo "Role: {$row['role']} | Admin: {$row['is_admin']}\n";
            echo "Password Changed: " . ($row['password_changed_at'] ? $row['password_changed_at'] : "NO (NULL)") . "\n";
            echo "---\n";
        }
    } else {
        echo "No users found\n";
    }
}

$mysqli->close();
?>
