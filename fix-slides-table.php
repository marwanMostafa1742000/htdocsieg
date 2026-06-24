<?php
require_once 'inc/db.php';

echo "<h1>إصلاح جدول السلايدرات</h1>";

// 1. عرض هيكل الجدول الحالي
$stmt = $pdo->query("DESCRIBE slides");
$columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
echo "<h3>الأعمدة الموجودة حالياً في جدول 'slides':</h3>";
echo "<ul>";
foreach ($columns as $col) {
    echo "<li>$col</li>";
}
echo "</ul>";

// 2. البحث عن عمود الصورة (قد يكون 'image', 'img', 'photo', 'image_url')
$imageColumn = null;
foreach ($columns as $col) {
    if (in_array($col, ['image', 'img', 'photo', 'image_url', 'url'])) {
        $imageColumn = $col;
        break;
    }
}

if ($imageColumn) {
    echo "<p>✅ تم العثور على عمود الصورة: <strong>$imageColumn</strong></p>";
    
    // 3. إضافة عمود image_path إذا لم يكن موجوداً
    try {
        $pdo->exec("ALTER TABLE slides ADD COLUMN image_path VARCHAR(255) DEFAULT NULL AFTER `$imageColumn`");
        echo "<p>✅ تم إضافة عمود 'image_path' بنجاح.</p>";
        
        // 4. نسخ البيانات من العمود القديم إلى العمود الجديد
        $pdo->exec("UPDATE slides SET image_path = `$imageColumn`");
        echo "<p>✅ تم نسخ البيانات من '$imageColumn' إلى 'image_path'.</p>";
        
        // 5. (اختياري) جعل العمود الجديد NOT NULL بعد التأكد
        // $pdo->exec("ALTER TABLE slides MODIFY image_path VARCHAR(255) NOT NULL");
        
    } catch (PDOException $e) {
        echo "<p style='color:red'>❌ خطأ: " . $e->getMessage() . "</p>";
    }
} else {
    echo "<p style='color:red'>❌ لم يتم العثور على أي عمود صور في الجدول. الرجاء إنشاء عمود 'image_path' يدوياً.</p>";
    echo "<p>يمكنك تنفيذ هذا الأمر في phpMyAdmin:</p>";
    echo "<code>ALTER TABLE slides ADD COLUMN image_path VARCHAR(255) DEFAULT NULL;</code>";
}

// 6. عرض عينة من البيانات بعد التعديل
echo "<h3>عينة من البيانات بعد الإصلاح:</h3>";
$stmt = $pdo->query("SELECT id, title, image_path FROM slides LIMIT 5");
$rows = $stmt->fetchAll();
echo "<table border='1' cellpadding='8'>";
echo "<tr><th>ID</th><th>Title</th><th>Image Path</th></tr>";
foreach ($rows as $row) {
    echo "<tr>";
    echo "<td>{$row['id']}</td>";
    echo "<td>" . htmlspecialchars($row['title']) . "</td>";
    echo "<td>" . htmlspecialchars($row['image_path']) . "</td>";
    echo "</tr>";
}
echo "</table>";

echo "<hr>";
echo "<p>✅ الآن يمكنك حذف هذا الملف وتجربة الصفحة الرئيسية. يجب أن تظهر الصور.</p>";
?>