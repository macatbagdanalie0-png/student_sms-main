<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

if (isLoggedIn()) {
    if (in_array($_SESSION['role'], ['super_admin', 'admin'])) {
        header('Location: ' . APP_URL . '/dashboard.php');
    } else {
        header('Location: ' . APP_URL . '/student_dashboard.php');
    }
} else {
    header('Location: ' . APP_URL . '/login.php');
}
exit;
