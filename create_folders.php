<?php
$folders = [
    'assets/uploads/production',
    'assets/uploads/maintenance'
];
foreach ($folders as $folder) {
    if (!file_exists($folder)) {
        mkdir($folder, 0777, true);
        echo "✅ تم إنشاء المجلد: $folder<br>";
    } else {
        echo "⚠️ المجلد موجود بالفعل: $folder<br>";
    }
}
?>