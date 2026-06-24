<?php
require_once 'inc/db.php';
require_once 'inc/functions.php';

echo "<h2>فحص بيانات الإنتاج</h2>";

// التحقق من وجود الجدول
$tableCheck = $pdo->query("SHOW TABLES LIKE 'production'");
if ($tableCheck->rowCount() == 0) {
    echo "<p style='color:red'>❌ جدول production غير موجود في قاعدة البيانات. يرجى تنفيذ استعلام SQL لإنشائه.</p>";
} else {
    // جلب جميع عناصر الإنتاج
    $stmt = $pdo->query("SELECT * FROM production");
    $items = $stmt->fetchAll();
    echo "<p>📊 عدد العناصر في الجدول: " . count($items) . "</p>";
    if (count($items) > 0) {
        echo "<table border='1' cellpadding='8'><tr><th>ID</th><th>Title</th><th>Language</th><th>Video URL</th><th>Image</th><th>Status</th></tr>";
        foreach ($items as $item) {
            echo "<tr>";
            echo "<td>{$item['id']}</td>";
            echo "<td>" . htmlspecialchars($item['title']) . "</td>";
            echo "<td>" . strtoupper($item['lang']) . "</td>";
            echo "<td>" . (empty($item['video_url']) ? '<span style="color:red">❌ فارغ</span>' : htmlspecialchars($item['video_url'])) . "</td>";
            echo "<td>" . ($item['image'] ? '✅' : '❌') . "</td>";
            echo "<td>" . ($item['status'] ? 'Active' : 'Inactive') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p style='color:orange'>⚠️ لا توجد عناصر في جدول production. أضف عناصر من لوحة التحكم admin/production.php أولاً.</p>";
    }
}
?>