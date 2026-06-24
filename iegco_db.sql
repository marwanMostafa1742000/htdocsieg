-- ============================================================
-- قاعدة بيانات IEGCO - النسخة النهائية والمظبطة بالكامل
-- ============================================================

-- ------------------------------------------------------------
-- 1. حذف وإنشاء قاعدة البيانات
-- ------------------------------------------------------------
DROP DATABASE IF EXISTS `iegco_db`;
CREATE DATABASE `iegco_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `iegco_db`;

-- ------------------------------------------------------------
-- 2. جدول الأدوار (Roles)
-- ------------------------------------------------------------
CREATE TABLE `roles` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `role_name` varchar(50) NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `role_name` (`role_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `roles` (`role_name`) VALUES ('admin'), ('user');

-- ------------------------------------------------------------
-- 3. جدول المستخدمين (Users)
-- ------------------------------------------------------------
CREATE TABLE `users` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `username` varchar(50) NOT NULL,
    `email` varchar(100) NOT NULL,
    `password` varchar(255) NOT NULL,
    `role` enum('admin','editor','user') DEFAULT 'user',
    `role_id` int(11) DEFAULT 2,
    `is_active` tinyint(1) DEFAULT 1,
    `profile_image` varchar(255) DEFAULT NULL,
    `reset_token` varchar(255) DEFAULT NULL,
    `reset_expires` timestamp NULL DEFAULT NULL,
    `last_login` timestamp NULL DEFAULT NULL,
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `username` (`username`),
    UNIQUE KEY `email` (`email`),
    KEY `role_id` (`role_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- كلمة المرور: admin123 (مشفرة)
INSERT INTO `users` (`username`, `email`, `password`, `role`, `role_id`, `is_active`) VALUES
('admin', 'admin@iegco.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 1, 1);

-- ------------------------------------------------------------
-- 4. جدول الإعدادات (Settings)
-- ------------------------------------------------------------
CREATE TABLE `settings` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `key_name` varchar(100) NOT NULL,
    `value` text DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `key_name` (`key_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `settings` (`key_name`, `value`) VALUES
('site_title', 'IEGCO - Industrial Printing Solutions'),
('site_description', 'Leading provider of industrial inkjet printers and coding machines in Egypt & Africa'),
('logo_path', 'assets/images/logo.png'),
('favicon', 'assets/images/favicon.ico'),
('contact_email', 'info@iegco.com'),
('contact_phone', '01003030381'),
('address', '15 May City - Cairo, Egypt'),
('facebook_url', 'https://www.facebook.com/iegco'),
('linkedin_url', 'https://www.linkedin.com/company/ieg-printing-solutions'),
('youtube_url', 'https://youtube.com/@integratedengineeringgroup'),
('whatsapp_number', '201003030381'),
('google_maps_embed', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3453.0!2d31.2357!3d30.0444!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMzDCsDAyJzQwLjAiTiAzMcKwMTQnMDguNSJF!5e0!3m2!1sen!2seg!4v1234567890'),
('stat_happy_clients', '1250'),
('stat_machines_installed', '3800'),
('stat_countries_exported', '28'),
('stat_support', '24/7');

-- ------------------------------------------------------------
-- 5. جدول اللغات (Languages)
-- ------------------------------------------------------------
CREATE TABLE `languages` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `code` varchar(10) NOT NULL,
    `name` varchar(50) NOT NULL,
    `flag` varchar(10) DEFAULT NULL,
    `direction` enum('ltr','rtl') DEFAULT 'ltr',
    `is_active` tinyint(1) DEFAULT 1,
    `is_default` tinyint(1) DEFAULT 0,
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `languages` (`code`, `name`, `flag`, `direction`, `is_active`, `is_default`) VALUES
('en', 'English', '🇬🇧', 'ltr', 1, 1),
('ar', 'العربية', '🇸🇦', 'rtl', 1, 0);

-- ------------------------------------------------------------
-- 6. جدول المنتجات (Products)
-- ------------------------------------------------------------
CREATE TABLE `products` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `name` varchar(200) NOT NULL,
    `slug` varchar(200) NOT NULL,
    `category` varchar(100) DEFAULT NULL,
    `description` text DEFAULT NULL,
    `specifications` text DEFAULT NULL,
    `image` varchar(255) DEFAULT NULL,
    `price` decimal(10,2) DEFAULT NULL,
    `pdf_catalog` varchar(255) DEFAULT NULL,
    `featured` tinyint(1) DEFAULT 0,
    `views` int(11) DEFAULT 0,
    `lang` varchar(5) DEFAULT 'en',
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `slug` (`slug`),
    KEY `idx_lang` (`lang`),
    KEY `idx_featured` (`featured`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `products` (`name`, `slug`, `category`, `description`, `specifications`, `image`, `price`, `featured`, `lang`) VALUES
('CIJ Printer X5000', 'cij-printer-x5000', 'CIJ Printers', 'طابعة مستمرة عالية السرعة للعبوات والكرتون.', 'السرعة: 300 م/دقيقة، دقة 600 نقطة/بوصة', 'assets/images/products/cij-x5000.jpg', 15000.00, 1, 'ar'),
('CIJ Printer X5000', 'cij-printer-x5000-en', 'CIJ Printers', 'High speed continuous inkjet printer for cartons and packaging.', 'Speed: 300 m/min, Resolution: 600 DPI', 'assets/images/products/cij-x5000.jpg', 15000.00, 1, 'en'),
('TIJ Printer Pro', 'tij-printer-pro', 'TIJ Printers', 'طباعة حرارية عالية الدقة للأسطح المختلفة.', 'دقة 1200 نقطة/بوصة، سرعة 50 م/دقيقة', 'assets/images/products/tij-pro.jpg', 8500.00, 1, 'ar'),
('TIJ Printer Pro', 'tij-printer-pro-en', 'TIJ Printers', 'High precision thermal inkjet printing for various surfaces.', 'Resolution 1200 DPI, Speed 50 m/min', 'assets/images/products/tij-pro.jpg', 8500.00, 1, 'en'),
('Laser Coder LX', 'laser-coder-lx', 'Laser Coders', 'نقش ليزر دائم على المعادن والبلاستيك.', 'قوة 30 واط، سرعة 200 حرف/ثانية', 'assets/images/products/laser-lx.jpg', 25000.00, 1, 'ar'),
('Laser Coder LX', 'laser-coder-lx-en', 'Laser Coders', 'Permanent laser marking on metals and plastics.', 'Power 30W, Speed 200 chars/sec', 'assets/images/products/laser-lx.jpg', 25000.00, 1, 'en');

-- ------------------------------------------------------------
-- 7. جدول القطاعات (Industries)
-- ------------------------------------------------------------
CREATE TABLE `industries` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `name` varchar(255) NOT NULL,
    `description` text DEFAULT NULL,
    `icon` varchar(100) DEFAULT 'fa-solid fa-industry',
    `image` varchar(255) DEFAULT NULL,
    `lang` varchar(5) DEFAULT 'ar',
    `order` int(11) DEFAULT 0,
    `status` tinyint(1) DEFAULT 1,
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `industries` (`name`, `description`, `icon`, `image`, `lang`, `order`, `status`) VALUES
('الصناعات الغذائية', 'حلول الطباعة للصناعات الغذائية والمشروبات', 'fa-solid fa-utensils', NULL, 'ar', 1, 1),
('Food & Beverage', 'Printing solutions for food and beverage industries', 'fa-solid fa-utensils', NULL, 'en', 1, 1),
('المستحضرات الدوائية', 'حلول الطباعة للصناعات الدوائية', 'fa-solid fa-capsules', NULL, 'ar', 2, 1),
('Pharmaceutical', 'Printing solutions for pharmaceutical industries', 'fa-solid fa-capsules', NULL, 'en', 2, 1),
('التعبئة والتغليف', 'حلول الطباعة لصناعات التعبئة والتغليف', 'fa-solid fa-box', NULL, 'ar', 3, 1),
('Packaging', 'Printing solutions for packaging industries', 'fa-solid fa-box', NULL, 'en', 3, 1),
('الأسمنت', 'حلول الطباعة لصناعة الأسمنت', 'fa-solid fa-hard-hat', NULL, 'ar', 4, 1),
('Cement', 'Printing solutions for cement industry', 'fa-solid fa-hard-hat', NULL, 'en', 4, 1),
('التصنيع', 'حلول الطباعة للصناعات التحويلية', 'fa-solid fa-industry', NULL, 'ar', 5, 1),
('Manufacturing', 'Printing solutions for manufacturing industries', 'fa-solid fa-industry', NULL, 'en', 5, 1);

-- ------------------------------------------------------------
-- 8. جدول الأسئلة الشائعة (FAQs)
-- ------------------------------------------------------------
CREATE TABLE `faqs` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `question` text NOT NULL,
    `answer` text NOT NULL,
    `order` int(11) DEFAULT 0,
    `status` tinyint(1) DEFAULT 1,
    `lang` varchar(5) DEFAULT 'en',
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `faqs` (`question`, `answer`, `order`, `status`, `lang`) VALUES
('ما هي فترة الضمان؟', 'ماكيناتنا تأتي بضمان لمدة عام كامل ضد عيوب الصناعة.', 1, 1, 'ar'),
('What is the warranty period?', 'Our machines come with a full 1-year warranty against manufacturing defects.', 1, 1, 'en'),
('هل توفرون قطع غيار؟', 'نعم، نوفر جميع قطع الغيار الأصلية لجميع موديلاتنا.', 2, 1, 'ar'),
('Do you provide spare parts?', 'Yes, we provide all original spare parts for all our models.', 2, 1, 'en'),
('كيف أحصل على دعم فني؟', 'يمكنك التواصل مع فريق الدعم الفني عبر الهاتف أو البريد الإلكتروني على مدار الساعة.', 3, 1, 'ar'),
('How can I get technical support?', 'You can contact our technical support team via phone or email 24/7.', 3, 1, 'en');

-- ------------------------------------------------------------
-- 9. جدول السلايدرات (Slides) - معدل بالكامل
-- ------------------------------------------------------------
CREATE TABLE `slides` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `title` varchar(255) NOT NULL,
    `subtitle` text DEFAULT NULL,
    `image_path` varchar(500) NOT NULL,
    `button_text` varchar(100) DEFAULT NULL,
    `button_link` varchar(500) DEFAULT NULL,
    `status` tinyint(1) DEFAULT 1,
    `order` int(11) DEFAULT 0,
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `slides` (`title`, `subtitle`, `image_path`, `button_text`, `button_link`, `order`, `status`) VALUES
('Industrial Printing Solutions', 'أحدث تقنيات الطباعة الصناعية في مصر وأفريقيا', 'assets/uploads/slides/slide1.jpg', 'اكتشف المزيد', 'products.php', 1, 1),
('Industrial Printing Solutions', 'Latest industrial printing technologies in Egypt and Africa', 'assets/uploads/slides/slide1.jpg', 'Discover More', 'products.php', 1, 1),
('طابعات CIJ عالية السرعة', 'حلول طباعة مستمرة لخطوط الإنتاج', 'assets/uploads/slides/slide2.jpg', 'طلب عرض سعر', 'quotation-request.php', 2, 1),
('High Speed CIJ Printers', 'Continuous printing solutions for production lines', 'assets/uploads/slides/slide2.jpg', 'Request Quote', 'quotation-request.php', 2, 1),
('خدمة ما بعد البيع', 'دعم فني وقطع غيار أصلية', 'assets/uploads/slides/slide3.jpg', 'اتصل بنا', 'contact.php', 3, 1),
('After Sales Service', 'Technical support and original spare parts', 'assets/uploads/slides/slide3.jpg', 'Contact Us', 'contact.php', 3, 1);

-- ------------------------------------------------------------
-- 10. جدول آراء العملاء (Testimonials)
-- ------------------------------------------------------------
CREATE TABLE `testimonials` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `client_name` varchar(100) NOT NULL,
    `client_position` varchar(100) DEFAULT NULL,
    `client_company` varchar(100) DEFAULT NULL,
    `content` text NOT NULL,
    `rating` int(11) DEFAULT 5,
    `order` int(11) DEFAULT 0,
    `status` tinyint(1) DEFAULT 1,
    `lang` varchar(5) DEFAULT 'en',
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `testimonials` (`client_name`, `client_position`, `client_company`, `content`, `rating`, `status`, `lang`) VALUES
('أحمد محمد', 'مدير المصنع', 'الشركة العربية للصناعات', 'طابعات IEGCO غيرت طريقة عملنا بالكامل، الجودة والسرعة مذهلة!', 5, 1, 'ar'),
('Ahmed Mohamed', 'Factory Manager', 'Arab Industrial Company', 'IEGCO printers completely changed our workflow, amazing quality and speed!', 5, 1, 'en'),
('سارة علي', 'رئيس قسم التعبئة', 'مصنع النيل للتعبئة', 'خدمة ما بعد البيع ممتازة والدعم الفني على أعلى مستوى.', 5, 1, 'ar'),
('Sara Ali', 'Packaging Department Head', 'Nile Packaging Factory', 'Excellent after-sales service and top-notch technical support.', 5, 1, 'en');

-- ------------------------------------------------------------
-- 11. جدول المدونة (Blog)
-- ------------------------------------------------------------
CREATE TABLE `blog_posts` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `title` varchar(200) NOT NULL,
    `slug` varchar(200) NOT NULL,
    `content` longtext NOT NULL,
    `excerpt` text DEFAULT NULL,
    `image` varchar(255) DEFAULT NULL,
    `views` int(11) DEFAULT 0,
    `status` tinyint(1) DEFAULT 1,
    `lang` varchar(5) DEFAULT 'en',
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `slug` (`slug`),
    KEY `idx_lang` (`lang`),
    KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `blog_posts` (`title`, `slug`, `content`, `excerpt`, `image`, `lang`) VALUES
('أحدث تقنيات الطباعة الصناعية', 'latest-industrial-printing-technologies', '<p>شهدت صناعة الطباعة الصناعية تطوراً هائلاً في السنوات الأخيرة...</p>', 'تعرف على أحدث التقنيات في عالم الطباعة الصناعية', 'assets/uploads/blog/tech1.jpg', 'ar'),
('Latest Industrial Printing Technologies', 'latest-industrial-printing-technologies-en', '<p>The industrial printing industry has witnessed tremendous development in recent years...</p>', 'Discover the latest technologies in industrial printing', 'assets/uploads/blog/tech1.jpg', 'en');

-- ------------------------------------------------------------
-- 12. جدول العملاء المحتملين (Leads)
-- ------------------------------------------------------------
CREATE TABLE `leads` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `name` varchar(100) NOT NULL,
    `email` varchar(100) NOT NULL,
    `phone` varchar(20) DEFAULT NULL,
    `company` varchar(100) DEFAULT NULL,
    `product_interest` varchar(100) DEFAULT NULL,
    `message` text DEFAULT NULL,
    `status` enum('new','contacted','converted') DEFAULT 'new',
    `ip_address` varchar(45) DEFAULT NULL,
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_status` (`status`),
    KEY `idx_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- 13. جدول محتويات الصفحات (Page Contents)
-- ------------------------------------------------------------
CREATE TABLE `page_contents` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `page` varchar(100) NOT NULL,
    `section` varchar(100) NOT NULL,
    `content` longtext NOT NULL,
    `language_code` varchar(5) NOT NULL,
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `page_section_lang` (`page`, `section`, `language_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `page_contents` (`page`, `section`, `content`, `language_code`) VALUES
('about', 'main_text', '<p>تأسست شركة IEGCO لتكون رائدة في مجال حلول الطباعة الصناعية والترميز في مصر وأفريقيا.</p>', 'ar'),
('about', 'main_text', '<p>IEGCO was founded to be a leader in industrial printing and coding solutions in Egypt and Africa.</p>', 'en'),
('about', 'vision', '<p>أن نكون الشريك الأول للطباعة الصناعية في أفريقيا والشرق الأوسط.</p>', 'ar'),
('about', 'vision', '<p>To be the first partner for industrial printing in Africa and the Middle East.</p>', 'en'),
('about', 'mission', '<p>تقديم تقنيات طباعة مبتكرة وخدمة متميزة لعملائنا.</p>', 'ar'),
('about', 'mission', '<p>Providing innovative printing technologies and excellent service to our customers.</p>', 'en'),
('about', 'image', 'assets/images/factory-placeholder.jpg', 'ar'),
('about', 'image', 'assets/images/factory-placeholder.jpg', 'en');

-- ------------------------------------------------------------
-- 14. جدول أقسام الصفحات (Page Sections)
-- ------------------------------------------------------------
CREATE TABLE `page_sections` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `section_key` varchar(100) NOT NULL,
    `title` varchar(255) DEFAULT NULL,
    `content` text DEFAULT NULL,
    `image` varchar(255) DEFAULT NULL,
    `button_text` varchar(100) DEFAULT NULL,
    `button_link` varchar(255) DEFAULT NULL,
    `order` int(11) DEFAULT 0,
    `status` tinyint(1) DEFAULT 1,
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `section_key` (`section_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `page_sections` (`section_key`, `title`, `content`, `button_text`, `button_link`, `order`, `status`) VALUES
('products', 'Our Industrial Solutions', 'مجموعة متكاملة من حلول الطباعة الصناعية', 'اعرف أكثر', 'products.php', 2, 1),
('stats', NULL, NULL, NULL, NULL, 3, 1),
('cta', 'Ready to Optimize Your Production Line?', 'احصل على استشارة مجانية الآن', 'احصل على استشارة مجانية', 'contact.php', 4, 1);

-- ------------------------------------------------------------
-- 15. جدول طلبات الصيانة (Maintenance Requests)
-- ------------------------------------------------------------
CREATE TABLE `maintenance_requests` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `customer_name` varchar(100) NOT NULL,
    `customer_email` varchar(100) NOT NULL,
    `customer_phone` varchar(20) DEFAULT NULL,
    `product_id` int(11) DEFAULT NULL,
    `title` varchar(255) NOT NULL,
    `description` text NOT NULL,
    `image_paths` text DEFAULT NULL,
    `customer_message` text DEFAULT NULL,
    `preferred_date` datetime DEFAULT NULL,
    `scheduled_date` datetime DEFAULT NULL,
    `status` enum('new','scheduled','in_progress','completed','cancelled','replied') DEFAULT 'new',
    `admin_reply` text DEFAULT NULL,
    `replied_at` timestamp NULL DEFAULT NULL,
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_status` (`status`),
    KEY `idx_email` (`customer_email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- 16. جدول ردود الصيانة (Maintenance Replies)
-- ------------------------------------------------------------
CREATE TABLE `maintenance_replies` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `request_id` int(11) NOT NULL,
    `reply` text NOT NULL,
    `replied_by` enum('admin','customer') DEFAULT 'admin',
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `request_id` (`request_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- 17. جدول الإنتاج (Production)
-- ------------------------------------------------------------
CREATE TABLE `production` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `title` varchar(200) NOT NULL,
    `description` text DEFAULT NULL,
    `image` varchar(255) DEFAULT NULL,
    `video_url` varchar(255) DEFAULT NULL,
    `order` int(11) DEFAULT 0,
    `status` tinyint(1) DEFAULT 1,
    `lang` varchar(5) DEFAULT 'en',
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `production` (`title`, `description`, `image`, `order`, `lang`) VALUES
('خط إنتاجنا الحديث', 'نحن نمتلك أحدث خطوط الإنتاج في المنطقة', 'assets/images/production/line1.jpg', 1, 'ar'),
('Our Modern Production Line', 'We have the most advanced production lines in the region', 'assets/images/production/line1.jpg', 1, 'en');

-- ------------------------------------------------------------
-- 18. جدول الصيانة (Maintenance)
-- ------------------------------------------------------------
CREATE TABLE `maintenance` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `title` varchar(200) NOT NULL,
    `description` text DEFAULT NULL,
    `image` varchar(255) DEFAULT NULL,
    `order` int(11) DEFAULT 0,
    `status` tinyint(1) DEFAULT 1,
    `lang` varchar(5) DEFAULT 'en',
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `maintenance` (`title`, `description`, `image`, `order`, `lang`) VALUES
('خدمات الصيانة الاحترافية', 'فريق متخصص لصيانة جميع أنواع الطابعات الصناعية', 'assets/images/maintenance/service1.jpg', 1, 'ar'),
('Professional Maintenance Services', 'Specialized team for all types of industrial printers', 'assets/images/maintenance/service1.jpg', 1, 'en');

-- ------------------------------------------------------------
-- 19. جدول إحصائيات الزوار (Visitor Stats)
-- ------------------------------------------------------------
CREATE TABLE `visitor_stats` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `visit_date` date NOT NULL,
    `page_views` int(11) DEFAULT 0,
    `unique_visitors` int(11) DEFAULT 0,
    PRIMARY KEY (`id`),
    UNIQUE KEY `visit_date` (`visit_date`),
    KEY `idx_visit_date` (`visit_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- 20. جدول تتبع الزيارات (Page Views)
-- ------------------------------------------------------------
CREATE TABLE `page_views` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `page_url` varchar(255) DEFAULT NULL,
    `ip_address` varchar(45) DEFAULT NULL,
    `user_agent` text DEFAULT NULL,
    `referrer` text DEFAULT NULL,
    `utm_source` varchar(100) DEFAULT NULL,
    `utm_medium` varchar(100) DEFAULT NULL,
    `utm_campaign` varchar(100) DEFAULT NULL,
    `utm_term` varchar(100) DEFAULT NULL,
    `utm_content` varchar(100) DEFAULT NULL,
    `view_date` date DEFAULT NULL,
    `view_time` time DEFAULT NULL,
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `view_date` (`view_date`),
    KEY `utm_campaign` (`utm_campaign`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- 21. جدول الحملات الإعلانية (Ad Campaigns)
-- ------------------------------------------------------------
CREATE TABLE `ad_campaigns` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `name` varchar(255) NOT NULL,
    `utm_source` varchar(100) DEFAULT NULL,
    `utm_medium` varchar(100) DEFAULT NULL,
    `utm_campaign` varchar(100) DEFAULT NULL,
    `start_date` date DEFAULT NULL,
    `end_date` date DEFAULT NULL,
    `budget` decimal(10,2) DEFAULT NULL,
    `status` tinyint(1) DEFAULT 1,
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- 22. جدول مناديب المبيعات (Sales Employees)
-- ------------------------------------------------------------
CREATE TABLE `sales_employees` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `name` varchar(100) NOT NULL,
    `email` varchar(100) NOT NULL,
    `phone` varchar(20) DEFAULT NULL,
    `hire_date` date DEFAULT NULL,
    `photo` varchar(255) DEFAULT NULL,
    `is_active` tinyint(1) DEFAULT 1,
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `sales_employees` (`name`, `email`, `phone`, `hire_date`) VALUES
('أحمد محمد', 'ahmed@iegco.com', '01000000001', '2024-01-01'),
('سارة علي', 'sara@iegco.com', '01000000002', '2024-02-01');

-- ------------------------------------------------------------
-- 23. جدول العملاء (Customers)
-- ------------------------------------------------------------
CREATE TABLE `customers` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `employee_id` int(11) DEFAULT NULL,
    `name` varchar(100) NOT NULL,
    `email` varchar(100) DEFAULT NULL,
    `phone` varchar(20) DEFAULT NULL,
    `company` varchar(100) DEFAULT NULL,
    `address` text DEFAULT NULL,
    `city` varchar(50) DEFAULT NULL,
    `country` varchar(50) DEFAULT NULL,
    `status` enum('active','inactive') DEFAULT 'active',
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `employee_id` (`employee_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `customers` (`employee_id`, `name`, `email`, `phone`, `company`) VALUES
(1, 'شركة النيل', 'nile@example.com', '01234567890', 'النيل للصناعات'),
(2, 'مصنع الأهرام', 'ahram@example.com', '01234567891', 'الأهرام للتعبئة');

-- ------------------------------------------------------------
-- 24. جدول أهداف المبيعات (Sales Targets)
-- ------------------------------------------------------------
CREATE TABLE `sales_targets` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `employee_id` int(11) NOT NULL,
    `target_amount` decimal(12,2) NOT NULL,
    `period_start` date NOT NULL,
    `period_end` date NOT NULL,
    `period_type` enum('monthly','quarterly','yearly') DEFAULT 'monthly',
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `employee_id` (`employee_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `sales_targets` (`employee_id`, `target_amount`, `period_start`, `period_end`, `period_type`) VALUES
(1, 500000.00, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 30 DAY), 'monthly');

-- ------------------------------------------------------------
-- 25. جدول منتجات المبيعات (Sales Products)
-- ------------------------------------------------------------
CREATE TABLE `sales_products` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `name` varchar(200) NOT NULL,
    `description` text DEFAULT NULL,
    `price` decimal(10,2) NOT NULL,
    `stock` int(11) DEFAULT 0,
    `status` tinyint(1) DEFAULT 1,
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `sales_products` (`name`, `description`, `price`, `stock`) VALUES
('طابعة حبر صناعي X1', 'طابعة حبر صناعي عالية الجودة', 12500.00, 10),
('ماكينة ترميز ليزر Y2', 'ماكينة ترميز ليزر دقيقة', 22500.00, 5),
('حبر طباعة صناعي 1L', 'حبر عالي الجودة لطابعات IEGCO', 350.00, 50);

-- ------------------------------------------------------------
-- 26. جدول المبيعات (Sales)
-- ------------------------------------------------------------
CREATE TABLE `sales` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `invoice_number` varchar(50) NOT NULL,
    `customer_id` int(11) DEFAULT NULL,
    `employee_id` int(11) DEFAULT NULL,
    `customer_name` varchar(100) NOT NULL,
    `customer_email` varchar(100) DEFAULT NULL,
    `customer_phone` varchar(20) DEFAULT NULL,
    `total_amount` decimal(10,2) NOT NULL,
    `discount` decimal(10,2) DEFAULT 0.00,
    `tax` decimal(10,2) DEFAULT 0.00,
    `grand_total` decimal(10,2) NOT NULL,
    `payment_status` enum('pending','paid','partially_paid') DEFAULT 'pending',
    `payment_method` varchar(50) DEFAULT NULL,
    `notes` text DEFAULT NULL,
    `status` enum('completed','cancelled','refunded') DEFAULT 'completed',
    `sale_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `invoice_number` (`invoice_number`),
    KEY `employee_id` (`employee_id`),
    KEY `customer_id` (`customer_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- 27. جدول عناصر المبيعات (Sale Items)
-- ------------------------------------------------------------
CREATE TABLE `sale_items` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `sale_id` int(11) NOT NULL,
    `product_id` int(11) DEFAULT NULL,
    `product_name` varchar(200) NOT NULL,
    `quantity` int(11) NOT NULL,
    `unit_price` decimal(10,2) NOT NULL,
    `total_price` decimal(10,2) NOT NULL,
    PRIMARY KEY (`id`),
    KEY `sale_id` (`sale_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- 28. جدول طلبات عروض الأسعار (Quotation Requests)
-- ------------------------------------------------------------
CREATE TABLE `quotation_requests` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `customer_name` varchar(100) NOT NULL,
    `customer_email` varchar(100) NOT NULL,
    `customer_phone` varchar(20) DEFAULT NULL,
    `company_name` varchar(100) DEFAULT NULL,
    `product_id` int(11) DEFAULT NULL,
    `product_details` text NOT NULL,
    `quantity` int(11) DEFAULT NULL,
    `message` text DEFAULT NULL,
    `status` enum('new','processing','completed','cancelled') DEFAULT 'new',
    `admin_reply` text DEFAULT NULL,
    `replied_at` timestamp NULL DEFAULT NULL,
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_status` (`status`),
    KEY `idx_email` (`customer_email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- 29. جدول الطلبات (Orders)
-- ------------------------------------------------------------
CREATE TABLE `orders` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `order_number` varchar(50) NOT NULL,
    `customer_name` varchar(100) NOT NULL,
    `customer_email` varchar(100) NOT NULL,
    `customer_phone` varchar(20) DEFAULT NULL,
    `address` text NOT NULL,
    `items` longtext NOT NULL,
    `total` decimal(10,2) NOT NULL,
    `notes` text DEFAULT NULL,
    `status` enum('pending','processing','completed','cancelled') DEFAULT 'pending',
    `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `order_number` (`order_number`),
    KEY `idx_status` (`status`),
    KEY `idx_email` (`customer_email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- 30. الفهارس النهائية
-- ------------------------------------------------------------
ALTER TABLE products ADD INDEX idx_lang (lang);
ALTER TABLE products ADD INDEX idx_status (status);
ALTER TABLE products ADD INDEX idx_featured (featured);

ALTER TABLE blog_posts ADD INDEX idx_lang (lang);
ALTER TABLE blog_posts ADD INDEX idx_status (status);

ALTER TABLE maintenance_requests ADD INDEX idx_status (status);
ALTER TABLE maintenance_requests ADD INDEX idx_email (customer_email);
ALTER TABLE maintenance_requests ADD INDEX idx_created (created_at);

ALTER TABLE quotation_requests ADD INDEX idx_status (status);
ALTER TABLE quotation_requests ADD INDEX idx_email (customer_email);
ALTER TABLE quotation_requests ADD INDEX idx_created (created_at);

ALTER TABLE leads ADD INDEX idx_status (status);
ALTER TABLE leads ADD INDEX idx_email (email);
ALTER TABLE leads ADD INDEX idx_created (created_at);

ALTER TABLE orders ADD INDEX idx_status (status);
ALTER TABLE orders ADD INDEX idx_email (customer_email);
ALTER TABLE orders ADD INDEX idx_order_number (order_number);

ALTER TABLE page_views ADD INDEX idx_view_date (view_date);
ALTER TABLE page_views ADD INDEX idx_utm_campaign (utm_campaign);

ALTER TABLE visitor_stats ADD INDEX idx_visit_date (visit_date);

-- ============================================================
-- انتهى الملف - جميع الجداول مظبطة
-- ============================================================
-- 1. إضافة عمود subtitle
ALTER TABLE `slides` ADD COLUMN `subtitle` TEXT NULL AFTER `title`;

-- 2. إضافة عمود button_text
ALTER TABLE `slides` ADD COLUMN `button_text` VARCHAR(100) NULL AFTER `image_path`;

-- 3. إضافة عمود button_link
ALTER TABLE `slides` ADD COLUMN `button_link` VARCHAR(500) NULL AFTER `button_text`;

-- 4. إضافة عمود status
ALTER TABLE `slides` ADD COLUMN `status` TINYINT(1) DEFAULT 1 AFTER `button_link`;

-- 5. إضافة عمود order
ALTER TABLE `slides` ADD COLUMN `order` INT(11) DEFAULT 0 AFTER `status`;

-- 6. إضافة عمود created_at
ALTER TABLE `slides` ADD COLUMN `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP AFTER `order`;

-- 7. إضافة عمود updated_at
ALTER TABLE `slides` ADD COLUMN `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER `created_at`;
-- إضافة جميع الأعمدة المفقودة في جدول slides
ALTER TABLE `slides` 
ADD COLUMN IF NOT EXISTS `subtitle` TEXT NULL AFTER `title`,
ADD COLUMN IF NOT EXISTS `button_text` VARCHAR(100) NULL AFTER `image_path`,
ADD COLUMN IF NOT EXISTS `button_link` VARCHAR(500) NULL AFTER `button_text`,
ADD COLUMN IF NOT EXISTS `status` TINYINT(1) DEFAULT 1 AFTER `button_link`,
ADD COLUMN IF NOT EXISTS `order` INT(11) DEFAULT 0 AFTER `status`,
ADD COLUMN IF NOT EXISTS `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP AFTER `order`,
ADD COLUMN IF NOT EXISTS `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER `created_at`;
-- حذف الجدول القديم
DROP TABLE IF EXISTS `slides`;

-- إنشاء الجدول الجديد مع جميع الأعمدة
CREATE TABLE `slides` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `title` varchar(255) NOT NULL,
    `subtitle` text DEFAULT NULL,
    `image_path` varchar(500) NOT NULL,
    `button_text` varchar(100) DEFAULT NULL,
    `button_link` varchar(500) DEFAULT NULL,
    `status` tinyint(1) DEFAULT 1,
    `order` int(11) DEFAULT 0,
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- إضافة بيانات تجريبية
INSERT INTO `slides` (`title`, `subtitle`, `image_path`, `button_text`, `button_link`, `order`, `status`) VALUES
('Welcome to IEGCO', 'Industrial Printing Solutions', 'assets/uploads/slides/slide1.jpg', 'Learn More', 'products.php', 1, 1),
('طابعات CIJ عالية السرعة', 'حلول طباعة مستمرة لخطوط الإنتاج', 'assets/uploads/slides/slide2.jpg', 'طلب عرض سعر', 'quotation-request.php', 2, 1);
-- إضافة الأعمدة المفقودة
ALTER TABLE `slides` 
ADD COLUMN IF NOT EXISTS `subtitle` TEXT NULL AFTER `title`,
ADD COLUMN IF NOT EXISTS `button_text` VARCHAR(100) NULL AFTER `image_path`,
ADD COLUMN IF NOT EXISTS `button_link` VARCHAR(500) NULL AFTER `button_text`,
ADD COLUMN IF NOT EXISTS `status` TINYINT(1) DEFAULT 1 AFTER `button_link`,
ADD COLUMN IF NOT EXISTS `order` INT(11) DEFAULT 0 AFTER `status`;
-- إضافة جميع الأعمدة المفقودة دفعة واحدة
ALTER TABLE `slides` 
ADD COLUMN IF NOT EXISTS `subtitle` TEXT NULL AFTER `title`,
ADD COLUMN IF NOT EXISTS `button_text` VARCHAR(100) NULL AFTER `image_path`,
ADD COLUMN IF NOT EXISTS `button_link` VARCHAR(500) NULL AFTER `button_text`,
ADD COLUMN IF NOT EXISTS `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER `created_at`;
-- تحديث روابط الأزرار في السلايدرات
UPDATE `slides` SET `button_link` = 'contact.php' WHERE `button_text` = 'اعرف أكثر' OR `button_text` = 'Learn More';

-- أو لو عايز تغير كل الروابط
UPDATE `slides` SET `button_link` = 'contact.php';
-- تحديث روابط السلايدرات لتكون contact.php
UPDATE `slides` SET `button_link` = 'contact.php' WHERE `button_link` IS NULL OR `button_link` = '';

-- عرض النتيجة
SELECT id, title, button_text, button_link FROM `slides`;
-- شوف البيانات الموجودة
SELECT id, title, button_text, button_link FROM slides;

-- لو button_link فاضي، حدّثه
UPDATE slides SET button_link = 'contact.php' WHERE button_link IS NULL OR button_link = '';

-- لو عايز تغير نص الزر
UPDATE slides SET button_text = 'اعرف أكثر' WHERE button_text = 'اكتشف المزيد' OR button_text = 'Learn More';
CREATE TABLE IF NOT EXISTS notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    type VARCHAR(50) NOT NULL,
    message TEXT NOT NULL,
    link VARCHAR(255),
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX (user_id),
    INDEX (is_read),
    INDEX (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
-- ====== تحديث كل المستخدمين بكلمة مرور واحدة ======
UPDATE `users` SET `password` = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';

-- ====== عرض النتيجة ======
SELECT id, username, role FROM users;
-- ============================================================
-- إعادة إنشاء جدول users من الصفر
-- ============================================================

-- 1. نسخ البيانات القديمة (احتياطي)
CREATE TABLE IF NOT EXISTS `users_backup` AS SELECT * FROM `users`;

-- 2. حذف الجدول القديم
DROP TABLE IF EXISTS `users`;

-- 3. إنشاء الجدول الجديد بكل الأعمدة المطلوبة
CREATE TABLE `users` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `username` varchar(50) NOT NULL,
    `full_name` varchar(100) NOT NULL DEFAULT '',
    `password` varchar(255) NOT NULL,
    `email` varchar(100) DEFAULT NULL,
    `phone` varchar(20) DEFAULT NULL,
    `profile_image` varchar(255) DEFAULT NULL,
    `role` enum('admin','maintenance','sales','production','viewer','editor') NOT NULL DEFAULT 'viewer',
    `department` varchar(50) DEFAULT NULL,
    `is_active` tinyint(1) NOT NULL DEFAULT 1,
    `created_by` int(11) DEFAULT NULL,
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `username` (`username`),
    UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. نقل البيانات القديمة
INSERT IGNORE INTO `users` (`id`, `username`, `full_name`, `password`, `email`, `profile_image`, `role`, `created_at`)
SELECT `id`, `username`, `username` as full_name, `password`, `email`, `profile_image`, `role`, `created_at`
FROM `users_backup`
WHERE `username` IS NOT NULL;

-- 5. تحديث البيانات
UPDATE `users` SET `full_name` = `username` WHERE `full_name` = '' OR `full_name` IS NULL;
UPDATE `users` SET `is_active` = 1 WHERE `is_active` IS NULL;

-- 6. إضافة المستخدمين الافتراضيين
INSERT IGNORE INTO `users` (`username`, `full_name`, `password`, `email`, `phone`, `role`, `department`, `is_active`) VALUES
('admin', 'Administrator', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@iegco.com', '01003030381', 'admin', 'إدارة', 1),
('marwan', 'Marwan Mostafa', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'marwan@iegco.com', '01003030381', 'admin', 'إدارة', 1),
('Mostafa', 'Mostafa Mohamed', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'mostafa@iegco.com', '01234567890', 'maintenance', 'الصيانة', 1),
('Ahmed', 'Ahmed Ali', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ahmed@iegco.com', '01123456789', 'sales', 'المبيعات', 1),
('sara', 'Sara Hassan', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'sara@iegco.com', '01098765432', 'production', 'الإنتاج', 1);

-- 7. عرض النتيجة
SELECT id, username, full_name, email, role, department, is_active FROM users;

-- 8. حذف النسخة الاحتياطية
DROP TABLE IF EXISTS `users_backup`;
SELECT id, username, role FROM users;
-- ====== إضافة مستخدمين جدد ======
INSERT IGNORE INTO `users` (`username`, `full_name`, `password`, `email`, `phone`, `role`, `department`, `is_active`) VALUES
('Mostafa', 'Mostafa Mohamed', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'mostafa@iegco.com', '01234567890', 'maintenance', 'الصيانة', 1),
('Ahmed', 'Ahmed Ali', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ahmed@iegco.com', '01123456789', 'sales', 'المبيعات', 1),
('sara', 'Sara Hassan', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'sara@iegco.com', '01098765432', 'production', 'الإنتاج', 1);
-- ====== إعادة ضبط كلمة المرور للجميع ======
UPDATE `users` SET `password` = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';

-- ====== عرض النتيجة ======
SELECT id, username, role FROM users;
-- ====== إضافة المستخدمين ======
INSERT IGNORE INTO `users` (`username`, `full_name`, `password`, `email`, `phone`, `role`, `department`, `is_active`) VALUES
('Mostafa', 'Mostafa Mohamed', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'mostafa@iegco.com', '01234567890', 'maintenance', 'الصيانة', 1),
('Ahmed', 'Ahmed Ali', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ahmed@iegco.com', '01123456789', 'sales', 'المبيعات', 1),
('sara', 'Sara Hassan', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'sara@iegco.com', '01098765432', 'production', 'الإنتاج', 1);
-- ====== تثبيت كلمة المرور للجميع ======
UPDATE `users` SET `password` = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';

-- ====== عرض النتيجة ======
SELECT id, username, role, password FROM users;
-- ====== 1. إضافة عمود is_active ======
ALTER TABLE `users` ADD COLUMN `is_active` TINYINT(1) NOT NULL DEFAULT 1;

-- ====== 2. إضافة مستخدمين جدد ======
INSERT IGNORE INTO `users` (`username`, `full_name`, `password`, `email`, `role`, `is_active`) VALUES
('Mostafa', 'Mostafa Mohamed', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'mostafa@iegco.com', 'maintenance', 1),
('sara', 'Sara Hassan', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'sara@iegco.com', 'production', 1);

-- ====== 3. تحديث المستخدمين الحاليين ======
UPDATE `users` SET `is_active` = 1 WHERE `is_active` IS NULL;

-- ====== 4. عرض النتيجة ======
SELECT id, username, role, is_active FROM users;
SELECT id, username, role FROM users WHERE username = 'Ahmed';
-- ====== إضافة عمود is_active ======
ALTER TABLE `users` ADD COLUMN `is_active` TINYINT(1) NOT NULL DEFAULT 1;

-- ====== تحديث المستخدمين الحاليين ======
UPDATE `users` SET `is_active` = 1 WHERE `is_active` IS NULL;

-- ====== عرض النتيجة ======
SELECT id, username, is_active FROM users;
-- ====== إنشاء جدول user_shifts ======
CREATE TABLE IF NOT EXISTS `user_shifts` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `user_id` int(11) NOT NULL,
    `shift_date` date NOT NULL,
    `check_in` datetime DEFAULT NULL,
    `check_out` datetime DEFAULT NULL,
    `status` enum('active','completed','missed') DEFAULT 'active',
    `notes` text DEFAULT NULL,
    `ip_address` varchar(45) DEFAULT NULL,
    `user_agent` text DEFAULT NULL,
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `user_id` (`user_id`),
    KEY `shift_date` (`shift_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ====== إضافة بعض البيانات التجريبية ======
INSERT INTO `user_shifts` (`user_id`, `shift_date`, `check_in`, `check_out`, `status`) VALUES
(7, CURDATE(), NOW(), NULL, 'active'),
(7, DATE_SUB(CURDATE(), INTERVAL 1 DAY), DATE_SUB(NOW(), INTERVAL 1 DAY), DATE_SUB(NOW(), INTERVAL 1 DAY) + INTERVAL 8 HOUR, 'completed'),
(7, DATE_SUB(CURDATE(), INTERVAL 2 DAY), DATE_SUB(NOW(), INTERVAL 2 DAY), DATE_SUB(NOW(), INTERVAL 2 DAY) + INTERVAL 7 HOUR, 'completed');

-- ====== عرض النتيجة ======
SELECT * FROM user_shifts;
-- ============================================================
-- إنشاء جدول user_shifts
-- ============================================================
CREATE TABLE IF NOT EXISTS `user_shifts` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `user_id` int(11) NOT NULL,
    `shift_date` date NOT NULL,
    `check_in` datetime DEFAULT NULL,
    `check_out` datetime DEFAULT NULL,
    `status` enum('active','completed','missed') DEFAULT 'active',
    `notes` text DEFAULT NULL,
    `ip_address` varchar(45) DEFAULT NULL,
    `user_agent` text DEFAULT NULL,
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `user_id` (`user_id`),
    KEY `shift_date` (`shift_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- إضافة بعض البيانات التجريبية
-- ============================================================
INSERT INTO `user_shifts` (`user_id`, `shift_date`, `check_in`, `check_out`, `status`) VALUES
(7, CURDATE(), NOW(), NULL, 'active'),
(7, DATE_SUB(CURDATE(), INTERVAL 1 DAY), DATE_SUB(NOW(), INTERVAL 1 DAY), DATE_SUB(NOW(), INTERVAL 1 DAY) + INTERVAL 8 HOUR, 'completed'),
(7, DATE_SUB(CURDATE(), INTERVAL 2 DAY), DATE_SUB(NOW(), INTERVAL 2 DAY), DATE_SUB(NOW(), INTERVAL 2 DAY) + INTERVAL 7 HOUR, 'completed'),
(22, CURDATE(), NOW() - INTERVAL 2 HOUR, NULL, 'active'),
(22, DATE_SUB(CURDATE(), INTERVAL 1 DAY), DATE_SUB(NOW(), INTERVAL 1 DAY), DATE_SUB(NOW(), INTERVAL 1 DAY) + INTERVAL 6 HOUR, 'completed');

-- ============================================================
-- عرض البيانات
-- ============================================================
SELECT * FROM `user_shifts`;