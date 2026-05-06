<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';

$hash = password_hash('Super@1234', PASSWORD_BCRYPT, ['cost' => 12]);

$db = Database::getConnection();
$stmt = $db->prepare('INSERT INTO users (username, password, email, role) VALUES (?, ?, ?, ?)');
$result = $stmt->execute(['superadmin', $hash, 'superadmin@test.com', 'super_admin']);

if ($result) {
    echo 'Super admin user created: superadmin / Super@1234';
} else {
    echo 'Failed to create user';
}
?>