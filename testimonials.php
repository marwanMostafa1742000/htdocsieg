<?php
require_once 'inc/db.php';
require_once 'inc/functions.php';

$lang = getCurrentLanguage();
$page_title = ($lang == 'ar') ? 'شهادات العملاء' : 'Testimonials';
include 'inc/header.php';

// ====== جلب الشهادات المعتمدة فقط ======
$stmt = $pdo->prepare("SELECT * FROM testimonials WHERE status = 1 ORDER BY created_at DESC");
$stmt->execute();
$testimonials = $stmt->fetchAll();
?>

<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h1 class="text-3xl md:text-4xl font-bold text-gray-800">
                <?= __('What Our Clients Say') ?>
            </h1>
            <div class="w-20 h-1 bg-red-iegco mx-auto mt-3 mb-4"></div>
            <p class="text-gray-600 text-lg max-w-2xl mx-auto">
                <?= __('Real experiences from our valued customers') ?>
            </p>
        </div>

        <?php if (empty($testimonials)): ?>
        <div class="text-center py-12">
            <i class="fas fa-star text-6xl text-gray-300 mb-4"></i>
            <p class="text-gray-500 text-lg"><?= ($lang=='ar')?'لا توجد شهادات عملاء حالياً':'No testimonials yet' ?></p>
            <a href="submit-testimonial.php" class="inline-block mt-4 bg-red-iegco text-white px-6 py-3 rounded-lg hover:bg-red-700 transition">
                <?= ($lang=='ar')?'كن أول من يضيف رأيه':'Be the first to add your review' ?>
            </a>
        </div>
        <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($testimonials as $t): ?>
            <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-lg transition border border-gray-100">
                <div class="flex items-center gap-1 text-yellow-400 mb-3">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <i class="fas fa-star <?= $i <= $t['rating'] ? '' : 'text-gray-300' ?>"></i>
                    <?php endfor; ?>
                </div>
                <p class="text-gray-700 text-sm leading-relaxed mb-4">
                    “<?= htmlspecialchars($t['content']) ?>”
                </p>
                <div class="border-t pt-4">
                    <h4 class="font-bold text-gray-800"><?= htmlspecialchars($t['client_name']) ?></h4>
                    <?php if (!empty($t['client_position'])): ?>
                    <p class="text-sm text-gray-500"><?= htmlspecialchars($t['client_position']) ?></p>
                    <?php endif; ?>
                    <?php if (!empty($t['client_company'])): ?>
                    <p class="text-sm text-gray-400"><?= htmlspecialchars($t['client_company']) ?></p>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- زر إضافة شهادة -->
        <div class="text-center mt-12">
            <a href="submit-testimonial.php" class="inline-flex items-center gap-2 bg-red-iegco text-white px-8 py-4 rounded-full font-semibold hover:bg-red-700 transition shadow-lg hover:shadow-xl">
                <i class="fas fa-pen"></i>
                <?= ($lang=='ar')?'أضف رأيك الآن':'Submit Your Testimonial' ?>
            </a>
        </div>
    </div>
</section>

<?php include 'inc/footer.php'; ?>