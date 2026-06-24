<?php
// ========== logout.php (في جذر المشروع) ==========
require_once 'inc/db.php';
require_once 'inc/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// تسجيل الخروج
logoutUser();

// توجيه إلى صفحة تسجيل الدخول
header('Location: login.php');
exit;
?>