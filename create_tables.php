<?php
require_once 'inc/db.php';

$sql = "
CREATE TABLE IF NOT EXISTS `production` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `video_url` varchar(255) DEFAULT NULL,
  `video_type` enum('youtube','upload') DEFAULT 'youtube',
  `order` int(11) DEFAULT 0,
  `status` tinyint(1) DEFAULT 1,
  `lang` varchar(5) DEFAULT 'en',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `maintenance` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `order` int(11) DEFAULT 0,
  `status` tinyint(1) DEFAULT 1,
  `lang` varchar(5) DEFAULT 'en',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
";

try {
    $pdo->exec($sql);
    echo "<div style='background:green; color:white; padding:20px;'>✅ تم إنشاء جدولي production و maintenance بنجاح!</div>";
    echo "<a href='admin/production.php'>الذهاب إلى إدارة الإنتاج</a>";
} catch (PDOException $e) {
    echo "<div style='background:red; color:white; padding:20px;'>❌ خطأ: " . $e->getMessage() . "</div>";
}
?>