<?php
// ========== تهيئة الملف ==========
$root = $_SERVER['DOCUMENT_ROOT'] . '/php/htdocsiegco/';

if (session_status() === PHP_SESSION_NONE) session_start();

// التحقق من تسجيل الدخول (للمشرفين فقط)
if (!isset($_SESSION['admin_id']) && !isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once $root . 'inc/db.php';
require_once $root . 'inc/functions.php';

// جلب بيانات المستخدم
$user_id = isset($_SESSION['admin_id']) ? $_SESSION['admin_id'] : $_SESSION['user_id'];

try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();
    
    if (!$user) {
        session_destroy();
        header('Location: login.php');
        exit;
    }
} catch (PDOException $e) {
    header('Location: login.php');
    exit;
}

$page_title = 'الملف الشخصي';

// ========== معالجة تحديث الملف الشخصي ==========
$success = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    
    if (empty($username) || empty($email)) {
        $error = '⚠️ يرجى ملء جميع الحقول المطلوبة';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = '⚠️ البريد الإلكتروني غير صحيح';
    } else {
        try {
            // التحقق من عدم وجود مستخدم بنفس البريد أو اسم المستخدم
            $check = $pdo->prepare("SELECT id FROM users WHERE (email = ? OR username = ?) AND id != ?");
            $check->execute([$email, $username, $user_id]);
            if ($check->rowCount() > 0) {
                $error = '⚠️ هذا البريد الإلكتروني أو اسم المستخدم مستخدم بالفعل';
            } else {
                $stmt = $pdo->prepare("UPDATE users SET username = ?, email = ? WHERE id = ?");
                $stmt->execute([$username, $email, $user_id]);
                $success = '✅ تم تحديث الملف الشخصي بنجاح';
                
                // تحديث بيانات الجلسة
                $_SESSION['admin_name'] = $username;
                
                // تحديث بيانات المستخدم
                $user['username'] = $username;
                $user['email'] = $email;
            }
        } catch (PDOException $e) {
            $error = '❌ خطأ في تحديث الملف الشخصي';
        }
    }
}

// ========== معالجة تغيير كلمة المرور ==========
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
        $error = '⚠️ يرجى ملء جميع الحقول';
    } elseif ($new_password !== $confirm_password) {
        $error = '⚠️ كلمتا المرور غير متطابقتين';
    } elseif (strlen($new_password) < 6) {
        $error = '⚠️ كلمة المرور يجب أن تكون 6 أحرف على الأقل';
    } else {
        // التحقق من كلمة المرور الحالية
        if (password_verify($current_password, $user['password'])) {
            $new_hash = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->execute([$new_hash, $user_id]);
            $success = '✅ تم تغيير كلمة المرور بنجاح';
        } else {
            $error = '⚠️ كلمة المرور الحالية غير صحيحة';
        }
    }
}

include $root . 'inc/header.php';
?>

<div class="bg-gray-50 min-h-screen py-8">
    <div class="container mx-auto px-4 max-w-3xl">
        <!-- العنوان -->
        <div class="flex flex-wrap justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">
                <i class="fas fa-user-circle text-blue-600 mr-2"></i>
                الملف الشخصي
            </h1>
            <a href="index.php" class="text-gray-600 hover:underline">
                <i class="fas fa-arrow-left mr-1"></i> العودة للرئيسية
            </a>
        </div>

        <!-- رسائل النجاح والخطأ -->
        <?php if ($success): ?>
            <div class="bg-green-100 border-r-4 border-green-500 text-green-700 p-4 rounded mb-4">
                <i class="fas fa-check-circle mr-2"></i> <?= $success ?>
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="bg-red-100 border-r-4 border-red-500 text-red-700 p-4 rounded mb-4">
                <i class="fas fa-exclamation-circle mr-2"></i> <?= $error ?>
            </div>
        <?php endif; ?>

        <!-- معلومات المستخدم -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-user-shield text-red-600 text-3xl"></i>
                </div>
                <div>
                    <h2 class="text-xl font-bold"><?= htmlspecialchars($user['username'] ?? '') ?></h2>
                    <p class="text-sm text-gray-500">
                        <?= htmlspecialchars($user['email'] ?? '') ?>
                    </p>
                    <p class="text-sm">
                        <span class="px-2 py-1 rounded-full text-xs bg-red-100 text-red-700">
                            👑 Admin (مدير)
                        </span>
                    </p>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div>
                    <span class="text-gray-500">تاريخ التسجيل:</span>
                    <span class="font-medium"><?= isset($user['created_at']) ? date('Y-m-d', strtotime($user['created_at'])) : 'غير معروف' ?></span>
                </div>
                <div>
                    <span class="text-gray-500">آخر تسجيل دخول:</span>
                    <span class="font-medium"><?= isset($user['last_login']) ? date('Y-m-d H:i', strtotime($user['last_login'])) : 'أول مرة' ?></span>
                </div>
            </div>
        </div>

        <!-- نموذج تحديث الملف الشخصي -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h3 class="text-lg font-bold mb-4 text-gray-800">
                <i class="fas fa-edit text-blue-600 mr-2"></i>
                تحديث الملف الشخصي
            </h3>
            
            <form method="POST">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-user text-blue-600 mr-1"></i>
                            اسم المستخدم *
                        </label>
                        <input type="text" name="username" value="<?= htmlspecialchars($user['username'] ?? '') ?>" 
                               required class="w-full border rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-envelope text-blue-600 mr-1"></i>
                            البريد الإلكتروني *
                        </label>
                        <input type="email" name="email" value="<?= htmlspecialchars($user['email'] ?? '') ?>" 
                               required class="w-full border rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
                
                <div class="mt-4">
                    <button type="submit" name="update_profile" 
                            class="bg-blue-600 text-white px-6 py-2.5 rounded-lg hover:bg-blue-700 transition">
                        <i class="fas fa-save mr-2"></i> تحديث الملف الشخصي
                    </button>
                </div>
            </form>
        </div>

        <!-- نموذج تغيير كلمة المرور -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-bold mb-4 text-gray-800">
                <i class="fas fa-key text-yellow-600 mr-2"></i>
                تغيير كلمة المرور
            </h3>
            
            <form method="POST">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-lock text-yellow-600 mr-1"></i>
                            كلمة المرور الحالية *
                        </label>
                        <input type="password" name="current_password" placeholder="••••••••" 
                               required class="w-full border rounded-lg p-2.5 focus:ring-2 focus:ring-yellow-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-lock text-yellow-600 mr-1"></i>
                            كلمة المرور الجديدة *
                        </label>
                        <input type="password" name="new_password" placeholder="••••••••" 
                               required class="w-full border rounded-lg p-2.5 focus:ring-2 focus:ring-yellow-500">
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-check-circle text-yellow-600 mr-1"></i>
                            تأكيد كلمة المرور الجديدة *
                        </label>
                        <input type="password" name="confirm_password" placeholder="••••••••" 
                               required class="w-full border rounded-lg p-2.5 focus:ring-2 focus:ring-yellow-500">
                    </div>
                </div>
                
                <div class="mt-4">
                    <button type="submit" name="change_password" 
                            class="bg-yellow-600 text-white px-6 py-2.5 rounded-lg hover:bg-yellow-700 transition">
                        <i class="fas fa-key mr-2"></i> تغيير كلمة المرور
                    </button>
                </div>
            </form>
        </div>
        
        <!-- زر تسجيل الخروج -->
        <div class="mt-6 text-center">
            <a href="logout.php" class="text-red-600 hover:underline">
                <i class="fas fa-sign-out-alt mr-1"></i> تسجيل الخروج
            </a>
        </div>
    </div>
</div>

<?php include $root . 'inc/footer.php'; ?>