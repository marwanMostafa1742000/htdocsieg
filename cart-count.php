<?php
// ====== تفعيل عرض الأخطاء ======
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/inc/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');

$count = 0;
if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $count += $item['quantity'];
    }
}

echo json_encode(['count' => $count]);
exit;
?>