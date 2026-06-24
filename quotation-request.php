<?php
require_once 'inc/db.php';
require_once 'inc/functions.php';

try {
    $pdo->query("SELECT product_id FROM quotation_requests LIMIT 1");
} catch (PDOException $e) {
    if ($e->getCode() == '42S22') {
        $pdo->exec("ALTER TABLE quotation_requests ADD COLUMN product_id INT NULL");
    }
}

if (session_status() === PHP_SESSION_NONE) session_start();

$lang = getCurrentLanguage();
$page_title = ($lang == 'ar') ? 'طلب عرض سعر' : 'Request Quotation';
$success = '';
$error = '';

$products = [];
try {
    $stmt = $pdo->query("SELECT id, name FROM products ORDER BY name");
    $products = $stmt->fetchAll();
} catch (PDOException $e) {
    $products = [];
}

$selected_product_id = isset($_GET['product_id']) ? (int)$_GET['product_id'] : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_quotation'])) {
    $customer_name = trim($_POST['customer_name'] ?? '');
    $customer_email = trim($_POST['customer_email'] ?? '');
    $customer_phone = trim($_POST['customer_phone'] ?? '');
    $company_name = trim($_POST['company_name'] ?? '');
    $product_id = !empty($_POST['product_id']) ? (int)$_POST['product_id'] : null;
    $product_details = trim($_POST['product_details'] ?? '');
    $quantity = (int)($_POST['quantity'] ?? 1);
    $message = trim($_POST['message'] ?? '');

    if (empty($customer_name) || empty($customer_email) || empty($product_details)) {
        $error = ($lang == 'ar') ? 'يرجى ملء جميع الحقول المطلوبة' : 'Please fill all required fields';
    } elseif (!filter_var($customer_email, FILTER_VALIDATE_EMAIL)) {
        $error = ($lang == 'ar') ? 'البريد الإلكتروني غير صحيح' : 'Invalid email';
    } else {
        $stmt = $pdo->prepare("INSERT INTO quotation_requests (customer_name, customer_email, customer_phone, company_name, product_id, product_details, quantity, message, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'new', NOW())");
        if ($stmt->execute([$customer_name, $customer_email, $customer_phone, $company_name, $product_id, $product_details, $quantity, $message])) {
            $success = ($lang == 'ar') ? 'تم إرسال طلب عرض السعر بنجاح' : 'Quotation request submitted successfully';
            $_POST = [];
        } else {
            $error = ($lang == 'ar') ? 'حدث خطأ، حاول مرة أخرى' : 'An error occurred, please try again';
        }
    }
}

include 'inc/header.php';
?>

<div class="container mx-auto px-4 py-12 max-w-3xl">
    <h1 class="text-3xl md:text-4xl font-bold text-center text-industrial-red mb-8">
        <?= __('Request Quotation') ?>
    </h1>

    <?php if ($success): ?>
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded">
        <i class="fas fa-check-circle mr-2"></i> <?= $success ?>
    </div>
    <?php endif; ?>
    <?php if ($error): ?>
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
        <i class="fas fa-exclamation-circle mr-2"></i> <?= $error ?>
    </div>
    <?php endif; ?>

    <form method="POST" class="bg-white shadow-lg rounded-2xl p-6 md:p-8 space-y-5">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block font-semibold text-gray-700 mb-1"><?= __('Full Name') ?> *</label>
                <input type="text" name="customer_name" value="<?= htmlspecialchars($_POST['customer_name'] ?? '') ?>" class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-red-500 focus:border-red-500" required>
            </div>
            <div>
                <label class="block font-semibold text-gray-700 mb-1"><?= __('Email') ?> *</label>
                <input type="email" name="customer_email" value="<?= htmlspecialchars($_POST['customer_email'] ?? '') ?>" class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-red-500 focus:border-red-500" required>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block font-semibold text-gray-700 mb-1"><?= __('Phone Number') ?></label>
                <input type="text" name="customer_phone" value="<?= htmlspecialchars($_POST['customer_phone'] ?? '') ?>" class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-red-500 focus:border-red-500">
            </div>
            <div>
                <label class="block font-semibold text-gray-700 mb-1"><?= __('Company Name') ?></label>
                <input type="text" name="company_name" value="<?= htmlspecialchars($_POST['company_name'] ?? '') ?>" class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-red-500 focus:border-red-500">
            </div>
        </div>

        <div>
            <label class="block font-semibold text-gray-700 mb-1"><?= __('Select Product') ?></label>
            <select name="product_id" class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-red-500 focus:border-red-500">
                <option value=""><?= __('-- Select a product --') ?></option>
                <?php foreach ($products as $p): ?>
                <option value="<?= $p['id'] ?>" <?= ($selected_product_id == $p['id'] || (isset($_POST['product_id']) && $_POST['product_id'] == $p['id'])) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($p['name']) ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label class="block font-semibold text-gray-700 mb-1"><?= __('Product Details') ?> *</label>
            <textarea name="product_details" rows="3" class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-red-500 focus:border-red-500" required><?= htmlspecialchars($_POST['product_details'] ?? '') ?></textarea>
        </div>
        <div>
            <label class="block font-semibold text-gray-700 mb-1"><?= __('Quantity') ?></label>
            <input type="number" name="quantity" value="<?= htmlspecialchars($_POST['quantity'] ?? 1) ?>" min="1" class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-red-500 focus:border-red-500">
        </div>
        <div>
            <label class="block font-semibold text-gray-700 mb-1"><?= __('Additional Message') ?></label>
            <textarea name="message" rows="3" class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-red-500 focus:border-red-500"><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
        </div>

        <button type="submit" name="submit_quotation" style="background-color:#E31E24; color:#FFFFFF; font-weight:bold; padding:14px 28px; border:none; border-radius:12px; width:100%; font-size:18px; cursor:pointer;">
            <i class="fas fa-paper-plane mr-2"></i> <?= __('Submit Quotation Request') ?>
        </button>
    </form>
</div>

<?php include 'inc/footer.php'; ?>