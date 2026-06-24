<?php
// ========== صفحة المدونة ==========
require_once 'inc/db.php';
require_once 'inc/functions.php';

$lang = getCurrentLanguage();
$page_title = ($lang == 'ar') ? 'المدونة - IEGCO' : 'Blog - IEGCO';
$page_description = ($lang == 'ar') ? 'آخر المقالات والأخبار من IEGCO' : 'Latest articles and news from IEGCO';

$posts = getBlogPosts();

include 'inc/header.php';
?>

<section class="py-12 md:py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-10">
            <h1 class="text-3xl md:text-4xl font-bold text-industrial-red mb-2">
                <?= ($lang == 'ar') ? '📰 المدونة' : '📰 Blog' ?>
            </h1>
            <div class="w-20 h-1 bg-industrial-red mx-auto"></div>
            <p class="text-gray-600 mt-3">
                <?= ($lang == 'ar') ? 'آخر المقالات والأخبار من IEGCO' : 'Latest articles and news from IEGCO' ?>
            </p>
        </div>

        <?php if (empty($posts)): ?>
            <div class="text-center py-12 bg-white rounded-xl shadow">
                <i class="fas fa-newspaper text-5xl text-gray-300 mb-3"></i>
                <p class="text-gray-500">
                    <?= ($lang == 'ar') ? 'لا توجد مقالات حالياً' : 'No posts yet' ?>
                </p>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($posts as $post): ?>
                    <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition group">
                        <?php if (!empty($post['image'])): ?>
                            <img src="assets/uploads/blog/<?= htmlspecialchars($post['image']) ?>" 
                                 alt="<?= htmlspecialchars($post['title']) ?>" 
                                 class="w-full h-48 object-cover group-hover:scale-105 transition duration-500">
                        <?php else: ?>
                            <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                                <i class="fas fa-image text-4xl text-gray-400"></i>
                            </div>
                        <?php endif; ?>
                        <div class="p-5">
                            <h2 class="text-xl font-bold mb-2"><?= htmlspecialchars($post['title']) ?></h2>
                            <p class="text-gray-600 text-sm mb-3">
                                <?= htmlspecialchars(substr($post['excerpt'] ?? $post['content'], 0, 120)) ?>...
                            </p>
                            <div class="flex justify-between items-center">
                                <span class="text-xs text-gray-400">
                                    <?= date('Y-m-d', strtotime($post['created_at'])) ?>
                                </span>
                                <a href="blog-details.php?slug=<?= urlencode($post['slug']) ?>" 
                                   class="text-industrial-red font-semibold inline-flex items-center gap-1 hover:gap-2 transition">
                                    <?= ($lang == 'ar') ? 'اقرأ المزيد' : 'Read More' ?>
                                    <i class="fas fa-arrow-right text-xs"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'inc/footer.php'; ?>