<?php
// ====== تفعيل عرض الأخطاء ======
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');

unset($_SESSION['cart']);
echo json_encode(['success' => true]);
exit;