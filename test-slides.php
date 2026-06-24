<?php
require_once 'inc/db.php';
require_once 'inc/functions.php';

echo "<h1>اختبار السلايدر والصورة</h1>";

// 1. جلب السلايدرات من قاعدة البيانات
$slides = getActiveSlides();
echo "<h2>البيانات من قاعدة البيانات (بعد معالجة getActiveSlides):</h2>";
if (empty($slides)) {
    echo "<p style='color:red'>❌ لا توجد سلايدرات نشطة في قاعدة البيانات!</p>";
} else {
    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>ID</th><th>العنوان</th><th>المسار الأصلي</th><th>المسار بعد التصحيح</th><th>هل الصورة موجودة؟</th><th>معاينة</th></tr>";
    foreach ($slides as $slide) {
        $image_path = $slide['image_path'];
        $full_path = $_SERVER['DOCUMENT_ROOT'] . '/php/htdocsiegco/' . $image_path;
        // تعديل المسار المطلق حسب هيكل مجلدك (قد تحتاج لتغييره)
        // بدلاً من ذلك، نستخدم مسار الموقع للتحقق
        $file_exists = file_exists($full_path);
        echo "<tr>";
        echo "<td>{$slide['id']}</td>";
        echo "<td>" . htmlspecialchars($slide['title']) . "</td>";
        echo "<td>" . htmlspecialchars($slide['image_path']) . "</td>";
        echo "<td>" . htmlspecialchars($image_path) . "</td>";
        echo "<td>" . ($file_exists ? "✅ نعم" : "❌ لا") . "</td>";
        echo "<td><img src='/$image_path' style='max-width:100px;' onerror=\"this.onerror=null; this.src='https://via.placeholder.com/100?text=خطأ+في+المسار';\"></td>";
        echo "</tr>";
    }
    echo "</table>";
}

// 2. عرض محتويات مجلد رفع الصور
$upload_dir = __DIR__ . '/assets/uploads/slides/';
echo "<h2>محتويات مجلد assets/uploads/slides/ :</h2>";
if (is_dir($upload_dir)) {
    $files = scandir($upload_dir);
    echo "<ul>";
    foreach ($files as $file) {
        if ($file != '.' && $file != '..') {
            echo "<li>$file</li>";
        }
    }
    echo "</ul>";
} else {
    echo "<p style='color:red'>⚠️ المجلد غير موجود: $upload_dir</p>";
    echo "<p>الرجاء إنشاء المجلد يدوياً ورفع الصور فيه.</p>";
}

// 3. معلومات إضافية
echo "<h2>المسار الكامل للمشروع:</h2>";
echo "<p>" . __DIR__ . "</p>";
echo "<h2>رابط الموقع الأساسي:</h2>";
echo "<p>http://" . $_SERVER['HTTP_HOST'] . "/php/htdocsiegco/</p>";
echo "<h2>نصائح:</h2>";
echo "<ul>
    <li>تأكد من أن الصور موجودة في المجلد assets/uploads/slides/</li>
    <li>تأكد من أن اسم الصورة في قاعدة البيانات مطابق تماماً لاسم الملف (مع الامتداد)</li>
    <li>تأكد من أن عمود 'image_path' في جدول 'slides' يحتوي على المسار النسبي الصحيح (مثل 'slide1.jpg' أو 'assets/uploads/slides/slide1.jpg')</li>
    <li>جرب استخدام مسار مطلق مثل /php/htdocsiegco/assets/uploads/slides/slide1.jpg</li>
</ul>";
?>