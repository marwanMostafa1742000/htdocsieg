<?php
// ========== تفاصيل المقال ==========
require_once 'inc/db.php';
require_once 'inc/functions.php';

$slug = isset($_GET['slug']) ? trim($_GET['slug']) : '';
$lang = getCurrentLanguage();

$post = null;
if (!empty($slug)) {
    $post = getPostBySlug($slug);
}

if (!$post) {
    $page_title = ($lang == 'ar') ? 'المقال غير موجود' : 'Post not found';
    include 'inc/header.php';
    echo "<div class='container mx-auto py-16 text-center'>";
    echo "<h1 class='text-3xl'>".__('Post not found')."</h1>";
    echo "<a href='blog.php' class='text-industrial-red mt-4 inline-block'>".__('Back to Blog')."</a>";
    echo "</div>";
    include 'inc/footer.php';
    exit;
}

$page_title = htmlspecialchars($post['title']);
include 'inc/header.php';

incrementPostViews($post['id']);
?>

<section class="py-12 md:py-16 bg-gray-50">
    <div class="container mx-auto px-4 max-w-3xl">
        <a href="blog.php" class="text-industrial-red hover:underline inline-block mb-4">
            <i class="fas fa-arrow-left mr-2"></i> <?= __('Back to Blog') ?>
        </a>
        <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4"><?= htmlspecialchars($post['title']) ?></h1>
        <div class="text-sm text-gray-500 mb-6">
            <i class="fas fa-calendar-alt mr-2"></i> <?= date('Y-m-d', strtotime($post['created_at'])) ?>
            <span class="mx-2">|</span>
            <i class="fas fa-eye mr-2"></i> <?= $post['views'] ?? 0 ?> <?= __('views') ?>
        </div>
        <?php if (!empty($post['image'])): ?>
            <img src="assets/uploads/blog/<?= htmlspecialchars($post['image']) ?>" 
                 alt="<?= htmlspecialchars($post['title']) ?>" 
                 class="w-full rounded-xl shadow-lg mb-8">
        <?php endif; ?>
        <div class="bg-white rounded-xl shadow-lg p-6 md:p-8 prose prose-lg max-w-none">
            <?= nl2br(htmlspecialchars_decode($post['content'])) ?>
        </div>
        <div class="mt-8 text-center">
            <a href="blog.php" class="text-industrial-red hover:underline">
                <i class="fas fa-arrow-left mr-2"></i> <?= __('Back to Blog') ?>
            </a>
        </div>
    </div>
</section>

<?php include 'inc/footer.php'; ?>