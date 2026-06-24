<?php
require_once __DIR__ . '/../inc/db.php';
require_once __DIR__ . '/../inc/functions.php';

if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$notifications = getNotificationCounts();
$total_notifications = array_sum($notifications);

$last_notification = null;
$lang = getCurrentLanguage();

// جلب آخر إشعار (صيانة، عرض سعر، عميل، طلب)
try {
    $stmt = $pdo->prepare("SELECT id, name, created_at, 'maintenance' as type FROM maintenance_requests WHERE status IN ('new', 'pending') ORDER BY created_at DESC LIMIT 1");
    $stmt->execute();
    $last = $stmt->fetch();
    if ($last) {
        $last_notification = [
            'id' => $last['id'],
            'type' => 'maintenance',
            'icon' => 'fa-tools',
            'text' => ($lang == 'ar' ? 'طلب صيانة جديد من ' : 'New maintenance from ') . htmlspecialchars($last['name']),
            'link' => 'maintenance-requests.php?id=' . $last['id'],
            'time' => time_elapsed($last['created_at'])
        ];
    }
    
    $stmt = $pdo->prepare("SELECT id, company_name, created_at, 'quotation' as type FROM quotation_requests WHERE status IN ('new', 'pending') ORDER BY created_at DESC LIMIT 1");
    $stmt->execute();
    $last = $stmt->fetch();
    if ($last && (!$last_notification || strtotime($last['created_at']) > strtotime($last_notification['time_raw'] ?? '1970-01-01'))) {
        $last_notification = [
            'id' => $last['id'],
            'type' => 'quotation',
            'icon' => 'fa-file-invoice',
            'text' => ($lang == 'ar' ? 'عرض سعر جديد من ' : 'New quotation from ') . htmlspecialchars($last['company_name']),
            'link' => 'quotation-requests.php?id=' . $last['id'],
            'time' => time_elapsed($last['created_at'])
        ];
    }
    
    $stmt = $pdo->prepare("SELECT id, name, created_at, 'lead' as type FROM leads WHERE status = 'new' ORDER BY created_at DESC LIMIT 1");
    $stmt->execute();
    $last = $stmt->fetch();
    if ($last && (!$last_notification || strtotime($last['created_at']) > strtotime($last_notification['time_raw'] ?? '1970-01-01'))) {
        $last_notification = [
            'id' => $last['id'],
            'type' => 'lead',
            'icon' => 'fa-user-tie',
            'text' => ($lang == 'ar' ? 'عميل محتمل جديد: ' : 'New lead: ') . htmlspecialchars($last['name']),
            'link' => 'leads.php?id=' . $last['id'],
            'time' => time_elapsed($last['created_at'])
        ];
    }
    
    $stmt = $pdo->prepare("SELECT id, order_number, customer_name, created_at, 'order' as type FROM orders WHERE status = 'pending' ORDER BY created_at DESC LIMIT 1");
    $stmt->execute();
    $last = $stmt->fetch();
    if ($last && (!$last_notification || strtotime($last['created_at']) > strtotime($last_notification['time_raw'] ?? '1970-01-01'))) {
        $last_notification = [
            'id' => $last['id'],
            'type' => 'order',
            'icon' => 'fa-shopping-bag',
            'text' => ($lang == 'ar' ? 'طلب جديد: ' : 'New order: ') . htmlspecialchars($last['order_number']),
            'link' => 'orders.php?id=' . $last['id'],
            'time' => time_elapsed($last['created_at'])
        ];
    }
} catch (PDOException $e) {}

header('Content-Type: application/json');
echo json_encode([
    'total' => $total_notifications,
    'counts' => $notifications,
    'last' => $last_notification
]);
exit;
?>