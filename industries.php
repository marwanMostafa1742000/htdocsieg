<?php
require_once 'inc/db.php';
require_once 'inc/functions.php';

initVisitorStats();

$lang = getCurrentLanguage();
$page_title = ($lang == 'ar') ? 'القطاعات' : 'Industries';

// ====== جلب القطاعات ======
$industries = [];
try {
    // محاولة جلب القطاعات باللغة الحالية والنشطة
    $stmt = $pdo->prepare("SELECT * FROM industries WHERE status = 1 AND lang = ? ORDER BY `order` ASC");
    $stmt->execute([$lang]);
    $industries = $stmt->fetchAll();
    
    // إذا لم توجد قطاعات باللغة الحالية، جلب كل القطاعات النشطة
    if (empty($industries)) {
        $stmt = $pdo->query("SELECT * FROM industries WHERE status = 1 ORDER BY `order` ASC");
        $industries = $stmt->fetchAll();
    }
} catch (PDOException $e) {
    $industries = [];
}

// ====== مسار الموقع ======
$site_url = '/php/htdocsiegco/';

include 'inc/header.php';
?>

<style>
    .industry-icon-wrapper {
        width: 100%;
        height: 200px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f3f4f6;
        overflow: hidden;
        position: relative;
    }
    .industry-icon-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .industry-icon-wrapper i {
        font-size: 80px;
        color: #E31E24;
    }
    .industry-card {
        transition: all 0.3s ease;
    }
    .industry-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 30px rgba(0,0,0,0.12);
    }
</style>

<div class="container mx-auto px-4 py-12">
    <h1 class="text-3xl md:text-4xl font-bold text-center text-industrial-red mb-4">
        <?= __('Industries We Serve') ?>
    </h1>
    <p class="text-center text-gray-600 mb-8 max-w-2xl mx-auto">
        <?= __('Discover the industries where our printing solutions make a difference.') ?>
    </p>

    <?php if (empty($industries)): ?>
    <div class="text-center py-12 bg-white rounded-2xl shadow-lg">
        <i class="fas fa-industry text-6xl text-gray-300 mb-4"></i>
        <p class="text-gray-500 text-lg"><?= __('No industries available yet.') ?></p>
        <?php if (isAdmin()): ?>
        <a href="admin/industries.php" style="display:inline-block; background-color:#E31E24; color:#FFFFFF; font-weight:bold; padding:10px 24px; border:none; border-radius:50px; font-size:14px; text-decoration:none; cursor:pointer; margin-top:12px;">
            <i class="fas fa-plus mr-2"></i> <?= __('Add Industry') ?>
        </a>
        <?php endif; ?>
    </div>
    <?php else: ?>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($industries as $industry): ?>
        <div class="industry-card bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100">
            <!-- عرض الأيقونة أو الصورة -->
            <div class="industry-icon-wrapper">
                <?php 
                $icon_type = $industry['icon_type'] ?? 'fontawesome';
                $has_image = false;
                $image_url = '';
                
                // ====== معالجة الصورة ======
                if ($icon_type == 'image' && !empty($industry['image'])) {
                    // تجربة مسارات مختلفة
                    $image_path = $industry['image'];
                    
                    // المسار الكامل في السيرفر
                    $full_check = $_SERVER['DOCUMENT_ROOT'] . '/php/htdocsiegco/' . $image_path;
                    
                    if (file_exists($full_check)) {
                        $has_image = true;
                        $image_url = '/php/htdocsiegco/' . ltrim($image_path, '/');
                    } else {
                        // تجربة مسار بديل (بدون php/htdocsiegco/)
                        $alt_check = $_SERVER['DOCUMENT_ROOT'] . '/' . $image_path;
                        if (file_exists($alt_check)) {
                            $has_image = true;
                            $image_url = '/' . ltrim($image_path, '/');
                        }
                    }
                }
                ?>
                <?php if ($has_image): ?>
                    <img src="<?= $image_url ?>" alt="<?= htmlspecialchars($industry['name']) ?>" loading="lazy">
                <?php else: ?>
                    <i class="<?= htmlspecialchars($industry['icon'] ?? 'fa-solid fa-industry') ?>"></i>
                <?php endif; ?>
            </div>
            <div class="p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-2"><?= htmlspecialchars($industry['name']) ?></h3>
                <?php if (!empty($industry['description'])): ?>
                <p class="text-gray-600 text-sm leading-relaxed"><?= htmlspecialchars(substr($industry['description'], 0, 120)) ?>...</p>
                <?php endif; ?>
                <div class="mt-4">
                    <a href="products.php?industry=<?= $industry['id'] ?>" style="display:inline-block; background-color:#E31E24; color:#FFFFFF; font-weight:bold; padding:8px 20px; border:none; border-radius:50px; font-size:13px; text-decoration:none; cursor:pointer; transition:all 0.3s;">
                        <?= __('View Products') ?>
                        <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<?php include 'inc/footer.php'; ?>