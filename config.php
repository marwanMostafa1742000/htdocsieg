<?php
// ============================================================
// ====== config.php - إعدادات الأمان والتهيئة للرفع ======
// ============================================================

// ============================================================
// 1. إعدادات البيئة (Production / Development)
// ============================================================
define('ENVIRONMENT', 'production'); // production, development, staging

// ====== إظهار الأخطاء حسب البيئة ======
if (ENVIRONMENT === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// ============================================================
// 2. إعدادات قاعدة البيانات
// ============================================================
define('DB_HOST', 'localhost');
define('DB_NAME', 'iegco_db');
define('DB_USER', 'iegco_user');
define('DB_PASS', 'YourStrongPassword123!');
define('DB_CHARSET', 'utf8mb4');

// ============================================================
// 3. إعدادات الموقع الأساسية
// ============================================================
define('SITE_URL', 'https://iegco.com'); // رابط الموقع
define('SITE_NAME', 'IEGCO - Industrial Printing Solutions');
define('ADMIN_EMAIL', 'info@iegco.com');
define('TIMEZONE', 'Africa/Cairo');

// ====== ضبط المنطقة الزمنية ======
date_default_timezone_set(TIMEZONE);

// ============================================================
// 4. إعدادات الأمان (Security)
// ============================================================

// ====== 4.1 مفتاح التشفير ======
define('ENCRYPTION_KEY', 'iegco_secure_key_2024_!@#$%^&*()');

// ====== 4.2 حماية الجلسات ======
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 1);
ini_set('session.cookie_samesite', 'Strict');
ini_set('session.use_only_cookies', 1);
ini_set('session.gc_maxlifetime', 3600); // ساعة واحدة

// ====== 4.3 حماية XSS و CSRF ======
define('CSRF_TOKEN_NAME', 'csrf_token');
define('CSRF_TOKEN_LENGTH', 32);

// ====== 4.4 حماية الملفات ======
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf', 'doc', 'docx', 'xls', 'xlsx']);
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5 ميجابايت

// ============================================================
// 5. إعدادات SEO وتحسين محركات البحث
// ============================================================

// ====== 5.1 البيانات الوصفية الأساسية ======
define('SITE_DESCRIPTION', 'IEGCO - Integrated Engineering Group for industrial printing and coding solutions. Serving Egypt and the Middle East with cutting-edge technology.');
define('SITE_KEYWORDS', 'industrial printing, coding machines, inkjet printers, IEGCO, Egypt, Middle East, industrial solutions');
define('SITE_AUTHOR', 'IEGCO');
define('SITE_OG_IMAGE', SITE_URL . '/assets/images/og-image.jpg');

// ====== 5.2 إعدادات الروابط ======
define('URL_STRUCTURE', 'clean'); // clean, query
define('REMOVE_INDEX_PHP', true);

// ====== 5.3 إعدادات الصفحات ======
$seo_pages = [
    'home' => [
        'title' => 'IEGCO - Industrial Printing & Coding Solutions',
        'description' => 'Integrated Engineering Group for industrial printing and coding solutions in Egypt and the Middle East.',
        'keywords' => 'industrial printing, coding machines, IEGCO, Egypt'
    ],
    'products' => [
        'title' => 'Our Products - Industrial Printing Solutions',
        'description' => 'Discover our wide range of industrial inkjet printers and coding machines.',
        'keywords' => 'industrial printers, coding machines, inkjet printers'
    ],
    'industries' => [
        'title' => 'Industries We Serve - IEGCO',
        'description' => 'Explore the industries where our printing solutions make a difference.',
        'keywords' => 'printing solutions, industrial coding, packaging, manufacturing'
    ],
    'testimonials' => [
        'title' => 'Client Testimonials - IEGCO',
        'description' => 'What our clients say about IEGCO printing solutions.',
        'keywords' => 'client reviews, testimonials, customer feedback'
    ],
    'blog' => [
        'title' => 'Blog - IEGCO Printing Solutions',
        'description' => 'Latest news and articles about industrial printing and coding.',
        'keywords' => 'industrial printing news, coding technology, IEGCO blog'
    ],
    'contact' => [
        'title' => 'Contact Us - IEGCO',
        'description' => 'Get in touch with IEGCO for industrial printing solutions.',
        'keywords' => 'contact IEGCO, industrial printing, get a quote'
    ],
    'about' => [
        'title' => 'About IEGCO - Integrated Engineering Group',
        'description' => 'Learn about IEGCO, our mission, and our industrial printing solutions.',
        'keywords' => 'about IEGCO, industrial engineering, printing solutions'
    ]
];

// ============================================================
// 6. إعدادات الذكاء الاصطناعي و API
// ============================================================
define('AI_API_ENABLED', true);
define('AI_API_KEY', ''); // ضع مفتاح API هنا إن وجد
define('AI_API_URL', 'https://api.openai.com/v1/'); // مثال

// ============================================================
// 7. إعدادات البريد الإلكتروني
// ============================================================
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'info@iegco.com');
define('SMTP_PASS', 'your-email-password');
define('SMTP_SECURE', 'tls');

// ============================================================
// 8. إعدادات التخزين المؤقت (Cache)
// ============================================================
define('CACHE_ENABLED', true);
define('CACHE_LIFETIME', 3600); // ساعة واحدة
define('CACHE_DIR', __DIR__ . '/cache/');

// ============================================================
// 9. إعدادات الملفات والرفع
// ============================================================
define('UPLOAD_DIR', __DIR__ . '/uploads/');
define('UPLOAD_MAX_SIZE', 5 * 1024 * 1024);
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);

// ============================================================
// 10. دوال مساعدة للأمان
// ============================================================

// ====== 10.1 إنشاء CSRF Token ======
function generateCSRFToken() {
    if (empty($_SESSION[CSRF_TOKEN_NAME])) {
        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(CSRF_TOKEN_LENGTH));
    }
    return $_SESSION[CSRF_TOKEN_NAME];
}

// ====== 10.2 التحقق من CSRF Token ======
function verifyCSRFToken($token) {
    return isset($_SESSION[CSRF_TOKEN_NAME]) && hash_equals($_SESSION[CSRF_TOKEN_NAME], $token);
}

// ====== 10.3 تنظيف المدخلات ======
function sanitizeInput($input) {
    if (is_array($input)) {
        return array_map('sanitizeInput', $input);
    }
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

// ====== 10.4 التحقق من البريد الإلكتروني ======
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// ====== 10.5 التحقق من كلمة المرور (قوية) ======
function validatePassword($password) {
    // يجب أن تحتوي على الأقل 8 حروف، حرف كبير، حرف صغير، رقم، رمز خاص
    return strlen($password) >= 8 &&
           preg_match('/[A-Z]/', $password) &&
           preg_match('/[a-z]/', $password) &&
           preg_match('/[0-9]/', $password) &&
           preg_match('/[!@#$%^&*()\-_=+{};:,<.>]/', $password);
}

// ====== 10.6 تشفير البيانات ======
function encryptData($data) {
    $key = ENCRYPTION_KEY;
    $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length('aes-256-cbc'));
    $encrypted = openssl_encrypt($data, 'aes-256-cbc', $key, 0, $iv);
    return base64_encode($iv . $encrypted);
}

function decryptData($data) {
    $key = ENCRYPTION_KEY;
    $data = base64_decode($data);
    $iv_length = openssl_cipher_iv_length('aes-256-cbc');
    $iv = substr($data, 0, $iv_length);
    $encrypted = substr($data, $iv_length);
    return openssl_decrypt($encrypted, 'aes-256-cbc', $key, 0, $iv);
}

// ============================================================
// 11. دوال SEO و الـ Open Graph
// ============================================================

// ====== 11.1 الحصول على بيانات الصفحة لل SEO ======
function getPageSEO($page) {
    global $seo_pages;
    $default = [
        'title' => SITE_NAME,
        'description' => SITE_DESCRIPTION,
        'keywords' => SITE_KEYWORDS
    ];
    return isset($seo_pages[$page]) ? array_merge($default, $seo_pages[$page]) : $default;
}

// ====== 11.2 إنشاء تاج الـ Title ======
function getTitle($page, $lang = 'ar') {
    $seo = getPageSEO($page);
    $title = $seo['title'];
    if ($lang === 'ar') {
        // ترجمة العناوين للعربية إن وجدت
        $ar_titles = [
            'home' => 'IEGCO - حلول الطباعة والترميز الصناعية',
            'products' => 'منتجاتنا - حلول الطباعة الصناعية',
            'industries' => 'القطاعات التي نخدمها - IEGCO',
            'testimonials' => 'آراء العملاء - IEGCO',
            'blog' => 'المدونة - IEGCO',
            'contact' => 'اتصل بنا - IEGCO',
            'about' => 'عن الشركة - IEGCO'
        ];
        $title = isset($ar_titles[$page]) ? $ar_titles[$page] : $title;
    }
    return $title . ' | ' . SITE_NAME;
}

// ====== 11.3 إنشاء Meta Tags ======
function getMetaTags($page, $lang = 'ar') {
    $seo = getPageSEO($page);
    $url = SITE_URL . '/' . ($page == 'home' ? '' : $page);
    $description = $lang === 'ar' ? getArabicDescription($page) : $seo['description'];
    $keywords = $lang === 'ar' ? getArabicKeywords($page) : $seo['keywords'];
    
    return [
        'title' => getTitle($page, $lang),
        'description' => $description,
        'keywords' => $keywords,
        'url' => $url,
        'image' => SITE_OG_IMAGE,
        'site_name' => SITE_NAME
    ];
}

// ====== 11.4 ترجمات SEO للعربية ======
function getArabicDescription($page) {
    $descriptions = [
        'home' => 'مجموعة IEGCO للهندسة المتكاملة - حلول الطباعة والترميز الصناعية في مصر والشرق الأوسط.',
        'products' => 'اكتشف مجموعتنا الواسعة من طابعات الحبر الصناعي وماكينات الترميز.',
        'industries' => 'استكشف القطاعات التي تُحدث فيها حلول الطباعة لدينا فرقاً.',
        'testimonials' => 'ماذا يقول عملاؤنا عن حلول IEGCO للطباعة الصناعية.',
        'blog' => 'آخر الأخبار والمقالات عن الطباعة والترميز الصناعية.',
        'contact' => 'تواصل مع IEGCO للحصول على حلول الطباعة الصناعية.',
        'about' => 'تعرف على IEGCO ورؤيتنا في حلول الطباعة الصناعية.'
    ];
    return $descriptions[$page] ?? SITE_DESCRIPTION;
}

function getArabicKeywords($page) {
    $keywords = [
        'home' => 'طباعة صناعية, طابعات حبر, ترميز, IEGCO, مصر, الشرق الأوسط',
        'products' => 'طابعات صناعية, ماكينات ترميز, طابعات حبر',
        'industries' => 'حلول طباعة, ترميز صناعي, تغليف, تصنيع',
        'testimonials' => 'آراء العملاء, تقييمات, تجارب',
        'blog' => 'أخبار الطباعة, تكنولوجيا الترميز, مدونة IEGCO',
        'contact' => 'اتصل ب IEGCO, طباعة صناعية, طلب عرض سعر',
        'about' => 'عن IEGCO, هندسة صناعية, حلول طباعة'
    ];
    return $keywords[$page] ?? SITE_KEYWORDS;
}

// ============================================================
// 12. دوال الأمان الإضافية
// ============================================================

// ====== 12.1 منع حقن SQL ======
function preventSQLInjection($input) {
    global $pdo;
    if (is_array($input)) {
        return array_map('preventSQLInjection', $input);
    }
    return $pdo->quote($input);
}

// ====== 12.2 تسجيل محاولات الدخول الفاشلة ======
function logFailedLogin($username, $ip) {
    $log = date('Y-m-d H:i:s') . " | Username: $username | IP: $ip" . PHP_EOL;
    file_put_contents(__DIR__ . '/logs/failed_logins.log', $log, FILE_APPEND);
}

// ====== 12.3 التحقق من عدد محاولات الدخول ======
function checkLoginAttempts($ip, $limit = 5, $timeframe = 900) {
    $logFile = __DIR__ . '/logs/failed_logins.log';
    if (!file_exists($logFile)) return false;
    
    $lines = file($logFile);
    $attempts = 0;
    $cutoff = time() - $timeframe;
    
    foreach ($lines as $line) {
        if (strpos($line, "IP: $ip") !== false) {
            $timestamp = strtotime(substr($line, 0, 19));
            if ($timestamp > $cutoff) {
                $attempts++;
            }
        }
    }
    
    return $attempts >= $limit;
}

// ====== 12.4 إنشاء sitemap.xml ======
function generateSitemap() {
    $pages = ['', 'products', 'industries', 'testimonials', 'blog', 'contact', 'about'];
    $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    
    foreach ($pages as $page) {
        $url = SITE_URL . '/' . ($page ? $page : '');
        $xml .= '  <url>' . "\n";
        $xml .= '    <loc>' . $url . '</loc>' . "\n";
        $xml .= '    <lastmod>' . date('Y-m-d') . '</lastmod>' . "\n";
        $xml .= '    <changefreq>' . ($page == '' ? 'daily' : 'weekly') . '</changefreq>' . "\n";
        $xml .= '    <priority>' . ($page == '' ? '1.0' : '0.8') . '</priority>' . "\n";
        $xml .= '  </url>' . "\n";
    }
    
    $xml .= '</urlset>';
    file_put_contents(__DIR__ . '/sitemap.xml', $xml);
    return $xml;
}

// ============================================================
// 13. دوال الذكاء الاصطناعي
// ============================================================

// ====== 13.1 تحليل النصوص ======
function analyzeText($text) {
    if (!AI_API_ENABLED || empty(AI_API_KEY)) {
        return null;
    }
    
    // هنا يمكنك إضافة تحليل باستخدام APIs مثل OpenAI
    // مثال باستخدام OpenAI
    $url = AI_API_URL . 'completions';
    $data = [
        'model' => 'text-davinci-003',
        'prompt' => "Analyze this text: $text",
        'max_tokens' => 100
    ];
    
    // تنفيذ الطلب (هذا مثال، يحتاج إلى مكتبة cURL)
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . AI_API_KEY
    ]);
    
    $response = curl_exec($ch);
    curl_close($ch);
    
    return json_decode($response, true);
}

// ====== 13.2 توليد وصف تلقائي للمنتجات ======
function generateProductDescription($name, $features) {
    if (!AI_API_ENABLED || empty(AI_API_KEY)) {
        return "Discover our premium $name. Perfect for industrial printing needs.";
    }
    
    // هذا مثال بسيط، يمكنك تحسينه
    return "Discover our premium $name with features including " . implode(', ', $features) . 
           ". Perfect for industrial printing and coding applications.";
}

// ============================================================
// 14. إعدادات التخزين المؤقت للصفحات
// ============================================================

function getCache($key) {
    if (!CACHE_ENABLED) return null;
    $file = CACHE_DIR . md5($key) . '.cache';
    if (!file_exists($file)) return null;
    if (time() - filemtime($file) > CACHE_LIFETIME) {
        unlink($file);
        return null;
    }
    return unserialize(file_get_contents($file));
}

function setCache($key, $data) {
    if (!CACHE_ENABLED) return;
    if (!is_dir(CACHE_DIR)) mkdir(CACHE_DIR, 0755, true);
    $file = CACHE_DIR . md5($key) . '.cache';
    file_put_contents($file, serialize($data));
}

// ============================================================
// 15. تهيئة الموقع (تشغيل عند التحميل)
// ============================================================

// ====== إنشاء المجلدات اللازمة ======
$folders = ['cache', 'logs', 'uploads', 'uploads/slides', 'uploads/products', 'uploads/profiles'];
foreach ($folders as $folder) {
    $path = __DIR__ . '/' . $folder;
    if (!is_dir($path)) {
        mkdir($path, 0755, true);
    }
}

// ====== إنشاء ملف sitemap ======
if (!file_exists(__DIR__ . '/sitemap.xml')) {
    generateSitemap();
}

// ====== إنشاء ملف robots.txt ======
if (!file_exists(__DIR__ . '/robots.txt')) {
    $robots = "User-agent: *\n";
    $robots .= "Allow: /\n";
    $robots .= "Disallow: /admin/\n";
    $robots .= "Disallow: /inc/\n";
    $robots .= "Sitemap: " . SITE_URL . "/sitemap.xml\n";
    file_put_contents(__DIR__ . '/robots.txt', $robots);
}

// ====== إنشاء ملف .htaccess (للأمان) ======
if (!file_exists(__DIR__ . '/.htaccess')) {
    $htaccess = "# ====== حماية الملفات الحساسة ======\n";
    $htaccess .= "<FilesMatch \"^\\.htaccess|\\.htpasswd|config\\.php|db\\.php\">\n";
    $htaccess .= "    Order Allow,Deny\n";
    $htaccess .= "    Deny from all\n";
    $htaccess .= "</FilesMatch>\n\n";
    $htaccess .= "# ====== حماية مجلد inc ======\n";
    $htaccess .= "<Directory \"inc\">\n";
    $htaccess .= "    Order Allow,Deny\n";
    $htaccess .= "    Deny from all\n";
    $htaccess .= "</Directory>\n\n";
    $htaccess .= "# ====== حماية مجلد admin ======\n";
    $htaccess .= "<Directory \"admin\">\n";
    $htaccess .= "    Order Allow,Deny\n";
    $htaccess .= "    Allow from all\n";
    $htaccess .= "</Directory>\n\n";
    $htaccess .= "# ====== إعدادات الأمان ======\n";
    $htaccess .= "Options -Indexes\n";
    $htaccess .= "ServerSignature Off\n";
    $htaccess .= "Header set X-Content-Type-Options \"nosniff\"\n";
    $htaccess .= "Header set X-Frame-Options \"DENY\"\n";
    $htaccess .= "Header set X-XSS-Protection \"1; mode=block\"\n";
    $htaccess .= "Header set Strict-Transport-Security \"max-age=31536000; includeSubDomains\"\n\n";
    $htaccess .= "# ====== إعادة توجيه HTTP إلى HTTPS ======\n";
    $htaccess .= "RewriteEngine On\n";
    $htaccess .= "RewriteCond %{HTTPS} off\n";
    $htaccess .= "RewriteRule ^(.*)$ https://%{HTTP_HOST}/$1 [R=301,L]\n\n";
    $htaccess .= "# ====== إعادة توجيه بدون www إلى www ======\n";
    $htaccess .= "RewriteCond %{HTTP_HOST} !^www\\. [NC]\n";
    $htaccess .= "RewriteRule ^(.*)$ https://www.%{HTTP_HOST}/$1 [R=301,L]\n\n";
    $htaccess .= "# ====== تنظيف الروابط (إزالة .php) ======\n";
    $htaccess .= "RewriteCond %{REQUEST_FILENAME} !-f\n";
    $htaccess .= "RewriteCond %{REQUEST_FILENAME} !-d\n";
    $htaccess .= "RewriteRule ^([^/]+)/?$ $1.php [L]\n";
    file_put_contents(__DIR__ . '/.htaccess', $htaccess);
}

// ============================================================
// 16. إعدادات Google Analytics و Tracking
// ============================================================
define('GA_TRACKING_ID', 'UA-XXXXXXXXX-1'); // ضع معرف Google Analytics

// ============================================================
// 17. إعدادات الصفحات الاجتماعية
// ============================================================
define('FB_APP_ID', '');
define('TWITTER_HANDLE', '@iegco');
define('INSTAGRAM_URL', 'https://instagram.com/iegco');
define('LINKEDIN_URL', 'https://linkedin.com/company/iegco');
define('YOUTUBE_URL', 'https://youtube.com/iegco');

// ============================================================
// 18. إعدادات الدفع (إن وجد)
// ============================================================
define('PAYMENT_ENABLED', false);
define('PAYMENT_GATEWAY', 'paymob'); // paymob, fawry, etc.
define('PAYMENT_API_KEY', '');
define('PAYMENT_MERCHANT_ID', '');

// ============================================================
// 19. إعدادات الإشعارات
// ============================================================
define('NOTIFICATION_EMAIL', 'info@iegco.com');
define('NOTIFICATION_SOUND', true);
define('NOTIFICATION_BROWSER', true);

// ============================================================
// 20. دالة التحقق النهائي
// ============================================================
function checkSystemRequirements() {
    $checks = [];
    
    // PHP Version
    $checks['php_version'] = version_compare(PHP_VERSION, '7.4.0', '>=');
    
    // Extensions
    $checks['pdo'] = extension_loaded('pdo');
    $checks['mysqli'] = extension_loaded('mysqli');
    $checks['curl'] = extension_loaded('curl');
    $checks['gd'] = extension_loaded('gd');
    $checks['mbstring'] = extension_loaded('mbstring');
    $checks['openssl'] = extension_loaded('openssl');
    $checks['json'] = extension_loaded('json');
    $checks['session'] = extension_loaded('session');
    
    // Folders
    $checks['cache_folder'] = is_dir(CACHE_DIR);
    $checks['uploads_folder'] = is_dir(UPLOAD_DIR);
    
    return $checks;
}

// ====== تنفيذ فحص النظام ======
$system_checks = checkSystemRequirements();

// ====== تسجيل بدء التشغيل ======
if (ENVIRONMENT === 'development') {
    error_log('IEGCO System Started - ' . date('Y-m-d H:i:s'));
}

// ============================================================
// ====== نهاية الملف ======
// ============================================================
?>