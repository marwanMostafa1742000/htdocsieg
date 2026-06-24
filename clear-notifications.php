<?php
// ====== admin/clear-notifications.php ======
require_once __DIR__ . '/../inc/db.php';
require_once __DIR__ . '/../inc/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ====== التحقق من الأدمن ======
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT role FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user || $user['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

$type = $_GET['type'] ?? 'all';
$result = clearNotification($type);
$lang = getCurrentLanguage();

if ($result) {
    $_SESSION['success'] = __('All notifications marked as read');
} else {
    $_SESSION['error'] = __('Error updating notifications');
}

header('Location: notifications.php');
exit;
?>