<?php
require_once __DIR__ . '/config/database.php';

// Get the latest OTP for testadmin
$db = Database::getConnection();
$stmt = $db->prepare("
    SELECT o.otp_code FROM otps o
    INNER JOIN users u ON u.id = o.user_id
    WHERE u.username = 'testadmin'
    ORDER BY o.created_at DESC
    LIMIT 1
");
$stmt->execute();
$result = $stmt->fetch();

if ($result) {
    $hashed_otp = $result['otp_code'];
    // Try common OTPs to find which one works
    for ($i = 0; $i < 1000000; $i++) {
        $otp = str_pad($i, 6, '0', STR_PAD_LEFT);
        if (password_verify($otp, $hashed_otp)) {
            echo "OTP Found: " . $otp . "\n";
            exit;
        }
    }
    echo "OTP not found in range 0-999999\n";
} else {
    echo "No OTP found\n";
}
?>