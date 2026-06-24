<?php
require_once 'inc/db.php';
$upload_dir = 'assets/uploads/slides/';
$files = scandir($upload_dir);
$images = array_values(array_filter($files, function($f) {
    return !in_array($f, ['.', '..']) && preg_match('/\.(jpg|jpeg|png|gif|webp)$/i', $f);
}));
$stmt = $pdo->prepare("UPDATE slides SET image_path = ? WHERE id = ?");
$ids = [3,4,5,6,7,8,9];
foreach ($ids as $index => $id) {
    if (isset($images[$index])) {
        $stmt->execute([$images[$index], $id]);
        echo "تم تحديث السلايدر ID $id بالصورة: {$images[$index]}<br>";
    } else {
        echo "لا توجد صورة كافية للسلايدر ID $id<br>";
    }
}
echo "تم الانتهاء. يمكنك الآن حذف هذا الملف.";
?>