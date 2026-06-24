<?php
// ====== تفعيل عرض الأخطاء ======
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/inc/db.php';
require_once __DIR__ . '/inc/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['product_id'])) {
    echo json_encode(['success' => false, 'message' => 'طلب غير صحيح']);
    exit;
}

$product_id = (int)$_POST['product_id'];

try {
    // ====== جلب بيانات المنتج (بدون price إذا لم يكن موجوداً) ======
    $stmt = $pdo->prepare("SELECT id, name, image FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch();

    if (!$product) {
        echo json_encode(['success' => false, 'message' => 'المنتج غير موجود']);
        exit;
    }

    // ====== تهيئة السلة ======
    if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // ====== إضافة المنتج ======
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]['quantity']++;
    } else {
        $_SESSION['cart'][$product_id] = [
            'id'       => $product['id'],
            'name'     => $product['name'],
            'price'    => 0,
            'image'    => $product['image'] ?? '',
            'quantity' => 1
        ];
    }

    $total_count = array_sum(array_column($_SESSION['cart'], 'quantity'));

    echo json_encode([
        'success' => true,
        'message' => 'تم إضافة المنتج للسلة',
        'count'   => $total_count
    ]);

} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()
    ]);
}
exit;
?>