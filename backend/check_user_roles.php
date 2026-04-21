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

$email = 'fuckingshit@gmail.com';

// Get user
$result = $mysqli->query("SELECT id, email, role FROM users WHERE email = '$email'");
$user = $result->fetch_assoc();

if (!$user) {
    echo "❌ User not found\n";
    $mysqli->close();
    exit;
}

echo "=== ACCOUNT: $email ===\n";
echo "ID: {$user['id']}\n";
echo "Primary Role: {$user['role']}\n";

// Get assigned roles from model_has_roles table
$rolesResult = $mysqli->query(
    "SELECT r.name FROM roles r 
    INNER JOIN model_has_roles mhr ON r.id = mhr.role_id 
    WHERE mhr.model_id = {$user['id']} AND mhr.model_type = 'App\\\\Models\\\\User'"
);

echo "\nAssigned Roles (from Spatie):\n";
if ($rolesResult->num_rows > 0) {
    while ($role = $rolesResult->fetch_assoc()) {
        echo "  - {$role['name']}\n";
    }
} else {
    echo "  (none)\n";
}

// List all available roles
echo "\n=== ALL AVAILABLE ROLES IN SYSTEM ===\n";
$allRolesResult = $mysqli->query("SELECT name FROM roles ORDER BY name");
if ($allRolesResult->num_rows > 0) {
    while ($role = $allRolesResult->fetch_assoc()) {
        echo "  - {$role['name']}\n";
    }
} else {
    echo "  (no roles found)\n";
}

$mysqli->close();
?>

