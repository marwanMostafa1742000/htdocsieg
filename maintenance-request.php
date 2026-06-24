<?php
require_once 'inc/db.php';
require_once 'inc/functions.php';

// ====== إنشاء الأعمدة المفقودة ======
try {
    $pdo->query("SELECT product_id FROM maintenance_requests LIMIT 1");
} catch (PDOException $e) {
    if ($e->getCode() == '42S22') {
        $pdo->exec("ALTER TABLE maintenance_requests ADD COLUMN product_id INT NULL");
    }
}
try {
    $pdo->query("SELECT image_paths FROM maintenance_requests LIMIT 1");
} catch (PDOException $e) {
    if ($e->getCode() == '42S22') {
        $pdo->exec("ALTER TABLE maintenance_requests ADD COLUMN image_paths TEXT NULL");
    }
}

if (session_status() === PHP_SESSION_NONE) session_start();

$lang = getCurrentLanguage();
$page_title = ($lang == 'ar') ? 'طلب صيانة' : 'Request Maintenance';
$success = $error = '';

// ====== جلب المنتجات ======
$products = [];
try {
    // التحقق من وجود عمود lang
    $has_lang = $pdo->query("SHOW COLUMNS FROM products LIKE 'lang'")->rowCount() > 0;
    if ($has_lang) {
        $stmt = $pdo->prepare("SELECT id, name FROM products WHERE lang = ? ORDER BY name");
        $stmt->execute([$lang]);
        $products = $stmt->fetchAll();
        if (empty($products)) {
            $stmt = $pdo->query("SELECT id, name FROM products ORDER BY name");
            $products = $stmt->fetchAll();
        }
    } else {
        $stmt = $pdo->query("SELECT id, name FROM products ORDER BY name");
        $products = $stmt->fetchAll();
    }
} catch (PDOException $e) {
    $error = "خطأ في جلب المنتجات: " . $e->getMessage();
}

// ====== معالجة الطلب ======
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_request'])) {
    $customer_name = trim($_POST['customer_name'] ?? '');
    $customer_email = trim($_POST['customer_email'] ?? '');
    $customer_phone = trim($_POST['customer_phone'] ?? '');
    $product_id = !empty($_POST['product_id']) ? (int)$_POST['product_id'] : null;
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $image_paths = '';

    if (empty($customer_name) || empty($customer_email) || empty($title) || empty($description)) {
        $error = ($lang == 'ar') ? 'يرجى ملء جميع الحقول المطلوبة' : 'Please fill all required fields';
    } elseif (!filter_var($customer_email, FILTER_VALIDATE_EMAIL)) {
        $error = ($lang == 'ar') ? 'البريد الإلكتروني غير صحيح' : 'Invalid email';
    } else {
        // رفع الصور
        if (isset($_FILES['images']) && $_FILES['images']['error'][0] !== UPLOAD_ERR_NO_FILE) {
            $upload_dir = 'uploads/maintenance/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
            $uploaded = [];
            $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            for ($i = 0; $i < count($_FILES['images']['name']); $i++) {
                if ($_FILES['images']['error'][$i] === UPLOAD_ERR_OK) {
                    $type = mime_content_type($_FILES['images']['tmp_name'][$i]);
                    if (in_array($type, $allowed)) {
                        $ext = pathinfo($_FILES['images']['name'][$i], PATHINFO_EXTENSION);
                        $new_name = 'maintenance_' . time() . '_' . $i . '.' . $ext;
                        $target = $upload_dir . $new_name;
                        if (move_uploaded_file($_FILES['images']['tmp_name'][$i], $target)) {
                            $uploaded[] = $target;
                        }
                    }
                }
            }
            $image_paths = implode(',', $uploaded);
        }

        $stmt = $pdo->prepare("INSERT INTO maintenance_requests (customer_name, customer_email, customer_phone, product_id, title, description, image_paths, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, 'new', NOW())");
        if ($stmt->execute([$customer_name, $customer_email, $customer_phone, $product_id, $title, $description, $image_paths])) {
            $success = ($lang == 'ar') ? 'تم إرسال طلبك بنجاح. رقم الطلب: ' . $pdo->lastInsertId() : 'Your request has been submitted. Request ID: ' . $pdo->lastInsertId();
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
        <?= __('Submit Maintenance Request') ?>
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

    <form method="POST" enctype="multipart/form-data" class="bg-white shadow-lg rounded-2xl p-6 md:p-8 space-y-5">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block font-semibold text-gray-700 mb-1"><?= __('Customer Name') ?> *</label>
                <input type="text" name="customer_name" value="<?= htmlspecialchars($_POST['customer_name'] ?? '') ?>" class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-red-500 focus:border-red-500" required>
            </div>
            <div>
                <label class="block font-semibold text-gray-700 mb-1"><?= __('Email') ?> *</label>
                <input type="email" name="customer_email" value="<?= htmlspecialchars($_POST['customer_email'] ?? '') ?>" class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-red-500 focus:border-red-500" required>
            </div>
        </div>
        <div>
            <label class="block font-semibold text-gray-700 mb-1"><?= __('Phone Number') ?></label>
            <input type="text" name="customer_phone" value="<?= htmlspecialchars($_POST['customer_phone'] ?? '') ?>" class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-red-500 focus:border-red-500">
        </div>

        <!-- ====== قائمة المنتجات ====== -->
        <div>
            <label class="block font-semibold text-gray-700 mb-1"><?= __('Product (Optional)') ?></label>
            <select name="product_id" class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-red-500 focus:border-red-500">
                <option value=""><?= __('-- Select a product --') ?></option>
                <?php if (!empty($products)): ?>
                    <?php foreach ($products as $p): ?>
                    <option value="<?= $p['id'] ?>" <?= (isset($_POST['product_id']) && $_POST['product_id'] == $p['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($p['name']) ?>
                    </option>
                    <?php endforeach; ?>
                <?php else: ?>
                    <option value="" disabled><?= __('No products available. Please add products from admin.') ?></option>
                <?php endif; ?>
            </select>
            <?php if (empty($products)): ?>
            <p class="text-xs text-red-500 mt-1">⚠️ <?= __('No products found in database. Please add products first.') ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label class="block font-semibold text-gray-700 mb-1"><?= __('Issue Title') ?> *</label>
            <input type="text" name="title" value="<?= htmlspecialchars($_POST['title'] ?? '') ?>" class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-red-500 focus:border-red-500" required>
        </div>
        <div>
            <label class="block font-semibold text-gray-700 mb-1"><?= __('Issue Description') ?> *</label>
            <textarea name="description" rows="5" class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-red-500 focus:border-red-500" required><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
        </div>
        <div>
            <label class="block font-semibold text-gray-700 mb-1"><?= __('Upload Images (Optional)') ?></label>
            <input type="file" name="images[]" multiple accept="image/*" class="w-full border border-gray-300 rounded-xl px-4 py-3">
            <p class="text-xs text-gray-400 mt-1"><?= __('You can select multiple images (JPG, PNG, GIF, WEBP)') ?></p>
        </div>

        <button type="submit" name="submit_request" style="background-color: #E31E24; color: #FFFFFF; font-weight: bold; padding: 14px 28px; border: none; border-radius: 12px; width: 100%; font-size: 18px; cursor: pointer;">
            <i class="fas fa-paper-plane mr-2"></i> <?= __('Submit Request') ?>
        </button>
    </form>

    <section class="mt-16 bg-white shadow-lg rounded-2xl p-6 md:p-8 text-center">
        <h2 class="text-2xl md:text-3xl font-bold text-industrial-red"><?= __('Track Your Maintenance Request') ?></h2>
        <div class="w-20 h-1 bg-industrial-red mx-auto my-4"></div>
        <p class="text-gray-700 text-base max-w-2xl mx-auto mb-6">
            <?= __('Enter your request ID and email to check the status of your maintenance request.') ?>
        </p>
        <a href="track-request.php" style="display: inline-block; background-color: #E31E24; color: #FFFFFF; font-weight: bold; padding: 12px 30px; border: none; border-radius: 50px; font-size: 16px; text-decoration: none; cursor: pointer;">
            <i class="fas fa-search mr-2"></i> <?= __('Track Your Request') ?>
        </a>
    </section>
</div>

<?php include 'inc/footer.php'; ?>