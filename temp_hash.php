<?php
$hash = password_hash('Test1234', PASSWORD_BCRYPT, ['cost' => 12]);
echo "Hash: " . $hash . "\n";
echo "Verify: " . (password_verify('Test1234', $hash) ? 'Valid' : 'Invalid') . "\n";
?>