<?php
require_once __DIR__ . '/config/database.php';

$hash = password_hash('Test1234', PASSWORD_BCRYPT, ['cost' => 12]);
$db = Database::getConnection();
$stmt = $db->prepare("UPDATE users SET password = ? WHERE username = 'testadmin'");
$stmt->execute([$hash]);
echo "Updated testadmin password\n";
?>