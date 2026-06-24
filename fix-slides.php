<?php
require_once 'inc/db.php';
require_once 'inc/functions.php';

echo "<h1>إصلاح جدول السلايدر تلقائياً</h1>";

// 1. مسح جميع السلايدرات القديمة (التي لا تحتوي على مسار صورة)
$pdo->exec("DELETE FROM slides WHERE image_path IS NULL OR image_path = ''");
echo "<p>✅ تم حذف السجلات الفارغة.</p>";

// 2. جلب قائمة الصور من مجلد assets/uploads/slides/
$slides_dir = __DIR__ . '/assets/uploads/slides/';
$images = [];
if (is_dir($slides_dir)) {
    $files = scandir($slides_dir);
    foreach ($files as $file) {
        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
            $images[] = $file;
        }
    }
}

if (empty($images)) {
    echo "<p style='color:red'>❌ لا توجد صور في المجلد assets/uploads/slides/</p>";
    exit;
}

// 3. إدراج صور جديدة كسلايدرات (نشطة)
$count = 0;
foreach ($images as $index => $img) {
    $title = "صورة " . ($index+1);
    $subtitle = "Leading provider of industrial inkjet printers and coding machines";
    $button_link = "contact.php";
    $order = $index + 1;
    $status = 1;
    $image_path = "assets/uploads/slides/" . $img; // المسار النسبي من جذر الموقع
    
    $stmt = $pdo->prepare("INSERT INTO slides (title, subtitle, button_link, image_path, `order`, status) VALUES (?, ?, ?, ?, ?, ?)");
    if ($stmt->execute([$title, $subtitle, $button_link, $image_path, $order, $status])) {
        $count++;
    }
}

echo "<p style='color:green'>✅ تم إضافة $count سلايدر جديد بنجاح.</p>";
echo "<p><a href='index.php'>الذهاب إلى الصفحة الرئيسية</a></p>";
?>