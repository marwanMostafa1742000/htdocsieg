<?php
// ====== تفعيل عرض الأخطاء ======
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'inc/db.php';
require_once 'inc/functions.php';

// ====== التحقق من وجود الأعمدة المطلوبة ======
try {
    $pdo->query("SELECT image_paths FROM maintenance_requests LIMIT 1");
} catch (PDOException $e) {
    if ($e->getCode() == '42S22') {
        $pdo->exec("ALTER TABLE maintenance_requests ADD COLUMN image_paths TEXT NULL");
    }
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$lang = getCurrentLanguage();
$page_title = ($lang == 'ar') ? 'تتبع طلب الصيانة' : 'Track Maintenance Request';

$result = null;
$error = '';
$request_id = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['track_submit'])) {
    $request_id = trim($_POST['request_id'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if (empty($request_id) || empty($email)) {
        $error = ($lang == 'ar') ? 'يرجى إدخال رقم الطلب والبريد الإلكتروني' : 'Please enter Request ID and Email';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM maintenance_requests WHERE id = ? AND customer_email = ?");
        $stmt->execute([$request_id, $email]);
        $result = $stmt->fetch();

        if (!$result) {
            $error = ($lang == 'ar') ? 'لم يتم العثور على طلب بهذه البيانات' : 'No request found with these details';
        }
    }
}

include 'inc/header.php';
?>

<div class="container mx-auto px-4 py-12 max-w-3xl">
    <h1 class="text-3xl md:text-4xl font-bold text-center text-black mb-8">
        <?= __('Track Your Maintenance Request') ?>
    </h1>

    <?php if ($error): ?>
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
        <i class="fas fa-exclamation-circle mr-2"></i> <?= $error ?>
    </div>
    <?php endif; ?>

    <?php if ($result): ?>
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded">
        <i class="fas fa-check-circle mr-2"></i> <?= ($lang == 'ar') ? 'تم العثور على الطلب' : 'Request found' ?>
    </div>
    <div class="bg-white shadow-lg rounded-2xl p-6 md:p-8 space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div><strong><?= __('Request ID') ?>:</strong> #<?= htmlspecialchars($result['id']) ?></div>
            <div><strong><?= __('Customer Name') ?>:</strong> <?= htmlspecialchars($result['customer_name']) ?></div>
            <div><strong><?= __('Email') ?>:</strong> <?= htmlspecialchars($result['customer_email']) ?></div>
            <div><strong><?= __('Phone') ?>:</strong> <?= htmlspecialchars($result['customer_phone'] ?? '-') ?></div>
            <div><strong><?= __('Issue Title') ?>:</strong> <?= htmlspecialchars($result['title']) ?></div>
            <div><strong><?= __('Status') ?>:</strong> 
                <span class="px-3 py-1 rounded-full text-sm font-semibold <?= 
                    $result['status'] == 'new' ? 'bg-yellow-100 text-yellow-800' : 
                    ($result['status'] == 'in_progress' ? 'bg-blue-100 text-blue-800' : 
                    ($result['status'] == 'completed' ? 'bg-green-100 text-green-800' : 
                    ($result['status'] == 'cancelled' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800'))) ?>">
                    <?= ucfirst($result['status']) ?>
                </span>
            </div>
        </div>
        <div>
            <strong><?= __('Issue Description') ?>:</strong>
            <p class="mt-1 text-gray-700"><?= nl2br(htmlspecialchars($result['description'])) ?></p>
        </div>
        <?php if (!empty($result['image_paths'])): ?>
        <div>
            <strong><?= __('Images') ?>:</strong>
            <div class="flex flex-wrap gap-2 mt-2">
                <?php foreach (explode(',', $result['image_paths']) as $img): if (trim($img)): ?>
                    <a href="<?= htmlspecialchars($img) ?>" target="_blank" class="inline-block bg-gray-200 hover:bg-gray-300 px-3 py-1 rounded text-sm">
                        <i class="fas fa-image mr-1"></i> <?= basename($img) ?>
                    </a>
                <?php endif; endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
        <div class="text-sm text-gray-500">
            <strong><?= __('Submitted on') ?>:</strong> <?= date('Y-m-d H:i', strtotime($result['created_at'])) ?>
        </div>
        <a href="track-request.php" style="display: inline-block; background-color: #E31E24; color: #FFFFFF; font-weight: bold; padding: 8px 20px; border: none; border-radius: 50px; font-size: 14px; text-decoration: none; cursor: pointer;">
            <i class="fas fa-search mr-1"></i> <?= __('Check another request') ?>
        </a>
    </div>
    <?php else: ?>
    <form method="POST" class="bg-white shadow-lg rounded-2xl p-6 md:p-8 space-y-5">
        <div>
            <label class="block font-semibold text-gray-700 mb-1"><?= __('Request ID') ?> *</label>
            <input type="number" name="request_id" value="<?= htmlspecialchars($request_id) ?>" class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-red-500 focus:border-red-500 transition" required>
        </div>
        <div>
            <label class="block font-semibold text-gray-700 mb-1"><?= __('Email') ?> *</label>
            <input type="email" name="email" value="<?= htmlspecialchars($email) ?>" class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-red-500 focus:border-red-500 transition" required>
        </div>

        <!-- ====== الزر الأحمر - بدون أي تأثير Hover ====== -->
        <button type="submit" name="track_submit" style="background-color: #E31E24; color: #FFFFFF; font-weight: bold; padding: 14px 28px; border: none; border-radius: 12px; width: 100%; font-size: 18px; cursor: pointer;">
            <i class="fas fa-search mr-2"></i> <?= __('Track Request') ?>
        </button>
    </form>
    <?php endif; ?>
</div>

<?php include 'inc/footer.php'; ?>