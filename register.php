<?php
// ========== تهيئة الملف ==========
$root = $_SERVER['DOCUMENT_ROOT'] . '/php/htdocsiegco/';

if (session_status() === PHP_SESSION_NONE) session_start();

// إذا كان المستخدم مسجل دخول بالفعل
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

require_once $root . 'inc/db.php';
require_once $root . 'inc/functions.php';

$page_title = 'إنشاء حساب جديد';
$error = null;
$success = null;

// ========== معالجة التسجيل ==========
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = '⚠️ يرجى ملء جميع الحقول';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = '⚠️ البريد الإلكتروني غير صحيح';
    } elseif (strlen($password) < 6) {
        $error = '⚠️ كلمة المرور يجب أن تكون 6 أحرف على الأقل';
    } elseif ($password !== $confirm_password) {
        $error = '⚠️ كلمتا المرور غير متطابقتين';
    } else {
        try {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
            $stmt->execute([$username]);
            if ($stmt->rowCount() > 0) {
                $error = '⚠️ اسم المستخدم "' . htmlspecialchars($username) . '" موجود بالفعل';
            } else {
                $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
                $stmt->execute([$email]);
                if ($stmt->rowCount() > 0) {
                    $error = '⚠️ البريد الإلكتروني "' . htmlspecialchars($email) . '" مسجل بالفعل';
                } else {
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'admin')");
                    $stmt->execute([$username, $email, $hashed_password]);
                    $success = '✅ تم إنشاء الحساب بنجاح! أنت الآن مشرف (Admin).';
                    $_POST = [];
                }
            }
        } catch (PDOException $e) {
            $error = '❌ خطأ في إنشاء الحساب: ' . $e->getMessage();
        }
    }
}

include $root . 'inc/header.php';
?>

<div class="min-h-screen bg-gray-50 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
        <div class="text-center">
            <img src="<?= getSetting('logo_path', 'assets/images/logo.png') ?>" 
                 alt="Logo" 
                 class="mx-auto h-20 w-auto">
            <h2 class="mt-6 text-3xl font-bold text-gray-900">
                إنشاء حساب جديد
            </h2>
            <p class="mt-2 text-sm text-gray-600">
                جميع المستخدمين الجدد يحصلون على صلاحية <strong>Admin</strong> 👑
            </p>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-8">
            <?php if ($error): ?>
                <div class="bg-red-100 border-r-4 border-red-500 text-red-700 p-4 rounded mb-4">
                    <i class="fas fa-exclamation-circle mr-2"></i> <?= $error ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="bg-green-100 border-r-4 border-green-500 text-green-700 p-4 rounded mb-4">
                    <i class="fas fa-check-circle mr-2"></i> <?= $success ?>
                    <div class="mt-3">
                        <a href="login.php" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition inline-block">
                            <i class="fas fa-sign-in-alt mr-2"></i> الذهاب لتسجيل الدخول
                        </a>
                    </div>
                </div>
            <?php endif; ?>
            
            <?php if (!$success): ?>
            <form method="POST" class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fas fa-user text-blue-600 mr-1"></i>
                        اسم المستخدم *
                    </label>
                    <input type="text" 
                           name="username" 
                           placeholder="أدخل اسم المستخدم" 
                           value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                           required 
                           class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fas fa-envelope text-blue-600 mr-1"></i>
                        البريد الإلكتروني *
                    </label>
                    <input type="email" 
                           name="email" 
                           placeholder="admin@example.com" 
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                           required 
                           class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fas fa-lock text-blue-600 mr-1"></i>
                        كلمة المرور *
                    </label>
                    <input type="password" 
                           name="password" 
                           placeholder="••••••••" 
                           required 
                           class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <small class="text-gray-500 text-xs">يجب أن تكون 6 أحرف على الأقل</small>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fas fa-check-circle text-blue-600 mr-1"></i>
                        تأكيد كلمة المرور *
                    </label>
                    <input type="password" 
                           name="confirm_password" 
                           placeholder="••••••••" 
                           required 
                           class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                
                <div>
                    <button type="submit" 
                            name="register" 
                            class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition duration-200 font-medium">
                        <i class="fas fa-user-plus mr-2"></i>
                        إنشاء حساب (Admin)
                    </button>
                </div>
            </form>
            <?php endif; ?>
            
            <div class="mt-4 text-center">
                <p class="text-sm text-gray-600">
                    لديك حساب بالفعل؟ 
                    <a href="login.php" class="text-blue-600 hover:underline">تسجيل الدخول</a>
                </p>
            </div>
        </div>
        
        <div class="text-center text-sm text-gray-500">
            © <?= date('Y') ?> IEGCO. جميع الحقوق محفوظة.
        </div>
    </div>
</div>

<?php include $root . 'inc/footer.php'; ?>