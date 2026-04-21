<?php
require 'vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

$mysqli = new mysqli(
    $_ENV['DB_HOST'],
    $_ENV['DB_USERNAME'],
    $_ENV['DB_PASSWORD'],
    $_ENV['DB_DATABASE']
);

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error . "\n");
}

echo "=== STAFF FIRST-LOGIN VERIFICATION ===\n\n";

$sql = "
SELECT u.id, u.email, u.role AS primary_role, u.password_changed_at, u.created_by_user_id,
       GROUP_CONCAT(r.name ORDER BY r.name SEPARATOR ', ') AS assigned_roles
FROM users u
LEFT JOIN model_has_roles mhr
  ON mhr.model_id = u.id AND mhr.model_type = 'App\\\\Models\\\\User'
LEFT JOIN roles r ON r.id = mhr.role_id
WHERE u.is_admin = 0 AND u.created_by_user_id IS NOT NULL
GROUP BY u.id, u.email, u.role, u.password_changed_at, u.created_by_user_id
ORDER BY u.id DESC
";

$res = $mysqli->query($sql);
if (!$res) {
    die("Query failed: " . $mysqli->error . "\n");
}

if ($res->num_rows === 0) {
    echo "No owner-created staff accounts found.\n";
    $mysqli->close();
    exit;
}

while ($row = $res->fetch_assoc()) {
    $roles = $row['assigned_roles'] ?: '(none)';
    $needsFirstLoginChange = is_null($row['password_changed_at']);

    echo "Email: {$row['email']}\n";
    echo "Primary Role: {$row['primary_role']}\n";
    echo "Assigned Roles: {$roles}\n";
    echo "Password Changed At: " . ($row['password_changed_at'] ?: 'NULL') . "\n";
    echo "Requires First-Login Password Change: " . ($needsFirstLoginChange ? 'YES' : 'NO') . "\n";
    echo "---\n";
}

$mysqli->close();
