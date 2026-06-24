<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>تشخيص قاعدة البيانات وجدول quotation_requests</h1>";

// الاتصال بقاعدة البيانات
require_once 'inc/db.php';

try {
    // اختبار الاتصال
    $pdo->query("SELECT 1");
    echo "<p style='color:green'>✅ الاتصال بقاعدة البيانات ناجح.</p>";
} catch (PDOException $e) {
    die("<p style='color:red'>❌ فشل الاتصال: " . $e->getMessage() . "</p>");
}

// عرض قاعدة البيانات الحالية
$stmt = $pdo->query("SELECT DATABASE()");
$db = $stmt->fetchColumn();
echo "<p>قاعدة البيانات المستخدمة: <strong>$db</strong></p>";

// فحص وجود الجدول quotation_requests
$stmt = $pdo->query("SHOW TABLES LIKE 'quotation_requests'");
if ($stmt->rowCount() > 0) {
    echo "<p style='color:green'>✅ جدول <strong>quotation_requests</strong> موجود مسبقًا.</p>";
} else {
    echo "<p style='color:red'>❌ جدول <strong>quotation_requests</strong> غير موجود. سيتم إنشاؤه الآن...</p>";
    
    // إنشاء الجدول
    $sql = "CREATE TABLE IF NOT EXISTS `quotation_requests` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `customer_name` varchar(100) NOT NULL,
        `customer_email` varchar(100) NOT NULL,
        `customer_phone` varchar(20) DEFAULT NULL,
        `company_name` varchar(100) DEFAULT NULL,
        `product_details` text NOT NULL,
        `quantity` int(11) DEFAULT NULL,
        `message` text DEFAULT NULL,
        `status` enum('new','processing','completed','cancelled') DEFAULT 'new',
        `admin_reply` text DEFAULT NULL,
        `replied_at` timestamp NULL DEFAULT NULL,
        `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    try {
        $pdo->exec($sql);
        echo "<p style='color:green'>✅ تم إنشاء جدول <strong>quotation_requests</strong> بنجاح.</p>";
    } catch (PDOException $e) {
        echo "<p style='color:red'>❌ فشل إنشاء الجدول: " . $e->getMessage() . "</p>";
    }
}

// عرض جميع الجداول في قاعدة البيانات
echo "<h3>جميع الجداول الموجودة:</h3>";
$tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
echo "<ul>";
foreach ($tables as $table) {
    echo "<li>$table</li>";
}
echo "</ul>";

// فحص ملفات إدارة المبيعات
echo "<h3>ملفات إدارة المبيعات:</h3>";
$files = [
    'admin/sales/products.php',
    'admin/sales/sales-create.php',
    'admin/sales/sales-list.php',
    'admin/sales/quotation-requests.php',
    'quotation-request.php'
];
foreach ($files as $file) {
    if (file_exists($file)) {
        echo "<p style='color:green'>✅ $file موجود</p>";
    } else {
        echo "<p style='color:red'>❌ $file غير موجود</p>";
    }
}
?>