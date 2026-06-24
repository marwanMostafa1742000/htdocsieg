<?php
require_once 'inc/db.php';
require_once 'inc/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$lang = getCurrentLanguage();
$page_title = ($lang == 'ar') ? 'إتمام الطلب' : 'Checkout';

// ====== جلب سعر المنتج من قاعدة البيانات ======
function getProductPrice($product_id) {
    global $pdo;
    try {
        // التحقق من وجود عمود price
        $pdo->query("SELECT price FROM products LIMIT 1");
        $stmt = $pdo->prepare("SELECT price FROM products WHERE id = ?");
        $stmt->execute([$product_id]);
        $result = $stmt->fetch();
        return $result ? (float)$result['price'] : 0;
    } catch (PDOException $e) {
        return 0;
    }
}

// ====== إذا تم تمرير product_id مباشرة ======
if (isset($_GET['product_id']) && empty($_SESSION['cart'])) {
    $product_id = (int)$_GET['product_id'];
    $stmt = $pdo->prepare("SELECT id, name, image FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch();
    if ($product) {
        $price = getProductPrice($product_id);
        $_SESSION['cart'][$product_id] = [
            'id'       => $product['id'],
            'name'     => $product['name'],
            'price'    => $price,
            'image'    => $product['image'] ?? '',
            'quantity' => 1
        ];
    }
}

$cart = $_SESSION['cart'] ?? [];
$total = 0;
foreach ($cart as $item) {
    $total += ($item['price'] ?? 0) * $item['quantity'];
}

if (empty($cart)) {
    header('Location: products.php');
    exit;
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    $customer_name = trim($_POST['customer_name'] ?? '');
    $customer_email = trim($_POST['customer_email'] ?? '');
    $customer_phone = trim($_POST['customer_phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $notes = trim($_POST['notes'] ?? '');
    
    if (empty($customer_name) || empty($customer_email) || empty($customer_phone) || empty($address)) {
        $error = ($lang == 'ar') ? 'يرجى ملء جميع الحقول المطلوبة' : 'Please fill all required fields';
    } elseif (!filter_var($customer_email, FILTER_VALIDATE_EMAIL)) {
        $error = ($lang == 'ar') ? 'البريد الإلكتروني غير صحيح' : 'Invalid email';
    } else {
        // ====== التحقق من وجود جدول orders مع order_number ======
        try {
            $pdo->query("SELECT order_number FROM orders LIMIT 1");
        } catch (PDOException $e) {
            if ($e->getCode() == '42S22') {
                $pdo->exec("DROP TABLE IF EXISTS orders");
                $pdo->exec("CREATE TABLE IF NOT EXISTS `orders` (
                    `id` int(11) NOT NULL AUTO_INCREMENT,
                    `order_number` varchar(50) NOT NULL,
                    `customer_name` varchar(100) NOT NULL,
                    `customer_email` varchar(100) NOT NULL,
                    `customer_phone` varchar(20) DEFAULT NULL,
                    `address` text NOT NULL,
                    `items` longtext NOT NULL,
                    `total` decimal(10,2) NOT NULL,
                    `notes` text DEFAULT NULL,
                    `status` varchar(20) DEFAULT 'pending',
                    `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
                    PRIMARY KEY (`id`),
                    UNIQUE KEY `order_number` (`order_number`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
            }
        }

        // ====== توليد رقم طلب فريد ======
        $order_number = 'ORD-' . date('Ymd') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
        
        try {
            $check_stmt = $pdo->prepare("SELECT id FROM orders WHERE order_number = ?");
            $check_stmt->execute([$order_number]);
            while ($check_stmt->rowCount() > 0) {
                $order_number = 'ORD-' . date('Ymd') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
                $check_stmt->execute([$order_number]);
            }
        } catch (PDOException $e) {
            $order_number = 'ORD-' . date('Ymd') . '-' . rand(1000, 9999);
        }

        // ====== جلب الأسعار الحقيقية للعناصر قبل الحفظ ======
        $items_with_prices = [];
        foreach ($cart as $item) {
            $price = getProductPrice($item['id']);
            $items_with_prices[] = [
                'id'       => $item['id'],
                'name'     => $item['name'],
                'price'    => $price > 0 ? $price : ($item['price'] ?? 0),
                'image'    => $item['image'] ?? '',
                'quantity' => $item['quantity']
            ];
        }

        $items_json = json_encode($items_with_prices);
        
        // حساب المجموع الكلي
        $total_price = 0;
        foreach ($items_with_prices as $item) {
            $total_price += $item['price'] * $item['quantity'];
        }

        $stmt = $pdo->prepare("INSERT INTO orders (order_number, customer_name, customer_email, customer_phone, address, items, total, notes, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending', NOW())");
        if ($stmt->execute([$order_number, $customer_name, $customer_email, $customer_phone, $address, $items_json, $total_price, $notes])) {
            unset($_SESSION['cart']);
            $success = ($lang == 'ar') ? 'تم إرسال طلبك بنجاح. رقم الطلب: ' . $order_number : 'Your order has been placed. Order Number: ' . $order_number;
        } else {
            $error = ($lang == 'ar') ? 'حدث خطأ أثناء إرسال الطلب' : 'An error occurred while placing the order';
        }
    }
}

include 'inc/header.php';
?>

<div class="container mx-auto px-4 py-12 max-w-3xl">
    <h1 class="text-3xl md:text-4xl font-bold text-center text-industrial-red mb-8">
        <?= __('Checkout') ?>
    </h1>

    <?php if ($success): ?>
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-6 mb-6 rounded-lg text-center">
        <i class="fas fa-check-circle text-4xl mb-2"></i>
        <p class="text-lg font-bold"><?= $success ?></p>
        <p class="text-sm text-gray-600 mt-2">
            <?= ($lang == 'ar') ? 'يمكنك تتبع طلبك باستخدام رقم الطلب أعلاه' : 'You can track your order using the order number above' ?>
        </p>
        <div class="flex flex-wrap gap-3 justify-center mt-4">
            <a href="track-order.php" style="display:inline-block; background-color:#E31E24; color:#FFFFFF; font-weight:bold; padding:10px 24px; border:none; border-radius:50px; font-size:14px; text-decoration:none; cursor:pointer;">
                <i class="fas fa-search mr-2"></i> <?= __('Track Order') ?>
            </a>
            <a href="products.php" style="display:inline-block; background-color:#E31E24; color:#FFFFFF; font-weight:bold; padding:10px 24px; border:none; border-radius:50px; font-size:14px; text-decoration:none; cursor:pointer;">
                <i class="fas fa-arrow-left mr-2"></i> <?= __('Continue Shopping') ?>
            </a>
        </div>
    </div>
    <?php else: ?>
    <?php if ($error): ?>
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
        <i class="fas fa-exclamation-circle mr-2"></i> <?= $error ?>
    </div>
    <?php endif; ?>

    <div class="bg-white rounded-2xl shadow-lg p-6 md:p-8">
        <h2 class="text-xl font-bold text-gray-800 mb-4"><?= __('Customer Information') ?></h2>
        <form method="POST">
            <div class="space-y-4">
                <div>
                    <label class="block font-semibold text-gray-700 mb-1"><?= __('Full Name') ?> *</label>
                    <input type="text" name="customer_name" class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-red-500 focus:border-red-500" required>
                </div>
                <div>
                    <label class="block font-semibold text-gray-700 mb-1"><?= __('Email') ?> *</label>
                    <input type="email" name="customer_email" class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-red-500 focus:border-red-500" required>
                </div>
                <div>
                    <label class="block font-semibold text-gray-700 mb-1"><?= __('Phone Number') ?> *</label>
                    <input type="tel" name="customer_phone" class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-red-500 focus:border-red-500" required>
                </div>
                <div>
                    <label class="block font-semibold text-gray-700 mb-1"><?= __('Address') ?> *</label>
                    <textarea name="address" rows="3" class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-red-500 focus:border-red-500" required></textarea>
                </div>
                <div>
                    <label class="block font-semibold text-gray-700 mb-1"><?= __('Order Notes (Optional)') ?></label>
                    <textarea name="notes" rows="2" class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-red-500 focus:border-red-500"></textarea>
                </div>
                <button type="submit" name="place_order" style="background-color:#E31E24; color:#FFFFFF; font-weight:bold; padding:14px 28px; border:none; border-radius:12px; width:100%; font-size:18px; cursor:pointer;">
                    <i class="fas fa-check-circle mr-2"></i> <?= __('Place Order') ?>
                </button>
            </div>
        </form>
    </div>
    <?php endif; ?>
</div>

<?php include 'inc/footer.php'; ?>