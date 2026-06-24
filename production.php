<?php
require_once 'inc/db.php';
require_once 'inc/functions.php';

$page_title = __('Production');
include 'inc/header.php';

$items = getAllProduction();
?>
<section class="py-12 md:py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-10">
            <h1 class="text-3xl md:text-4xl font-bold text-industrial-red mb-2"><?= __('Production') ?></h1>
            <div class="w-20 h-1 bg-industrial-red mx-auto"></div>
            <p class="text-gray-600 mt-3"><?= __('Our Production Facilities') ?></p>
        </div>

        <?php if (empty($items)): ?>
            <div class="text-center py-12 bg-white rounded-xl shadow">
                <i class="fas fa-industry text-5xl text-gray-300 mb-3"></i>
                <p class="text-gray-500"><?= __('No production content yet.') ?></p>
                <p class="text-gray-400 text-sm mt-2"><?= __('Check back later or add content from admin panel.') ?></p>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($items as $item): ?>
                    <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition group">
                        <?php if (!empty($item['image'])): ?>
                            <img src="assets/uploads/production/<?= $item['image'] ?>" class="w-full h-56 object-cover" onerror="this.src='https://placehold.co/600x400?text=No+Image'">
                        <?php else: ?>
                            <div class="w-full h-56 bg-gray-200 flex items-center justify-center">
                                <i class="fas fa-image text-4xl text-gray-400"></i>
                            </div>
                        <?php endif; ?>
                        <div class="p-5">
                            <h2 class="text-xl font-bold mb-2"><?= htmlspecialchars($item['title']) ?></h2>
                            <p class="text-gray-600 text-sm mb-4"><?= htmlspecialchars(substr($item['description'], 0, 100)) ?>...</p>
                            
                            <!-- عرض زر الفيديو إذا كان الرابط موجوداً -->
                            <?php if (!empty($item['video_url'])): ?>
                                <?php
                                // استخراج معرف الفيديو من رابط يوتيوب
                                $video_url = $item['video_url'];
                                $embed_url = '';
                                if (preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([^&]+)/', $video_url, $matches)) {
                                    $video_id = $matches[1];
                                    $embed_url = "https://www.youtube.com/embed/$video_id";
                                } elseif (strpos($video_url, 'youtube.com/embed/') !== false) {
                                    $embed_url = $video_url;
                                } else {
                                    $embed_url = $video_url;
                                }
                                ?>
                                <div class="mt-3">
                                    <button onclick="openVideoModal('<?= htmlspecialchars($embed_url) ?>', '<?= htmlspecialchars($item['title']) ?>')" class="inline-flex items-center gap-2 bg-industrial-red text-white px-3 py-1 rounded-full text-sm hover:bg-red-700 transition">
                                        <i class="fab fa-youtube"></i> <?= __('Watch Video') ?>
                                    </button>
                                </div>
                            <?php else: ?>
                                <div class="mt-3 text-gray-400 text-xs"><?= __('No video available') ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Modal لعرض الفيديو -->
<div id="videoModal" class="fixed inset-0 bg-black/90 z-50 hidden items-center justify-center" onclick="closeVideoModal()">
    <div class="relative w-full max-w-4xl mx-4">
        <div class="bg-white rounded-lg overflow-hidden">
            <div class="bg-gray-800 text-white px-4 py-2 flex justify-between items-center">
                <h3 id="videoModalTitle" class="font-semibold"></h3>
                <button onclick="closeVideoModal()" class="text-white text-2xl">&times;</button>
            </div>
            <div class="aspect-video">
                <iframe id="videoIframe" class="w-full h-full" src="" frameborder="0" allowfullscreen></iframe>
            </div>
        </div>
    </div>
</div>

<script>
    function openVideoModal(url, title) {
        const modal = document.getElementById('videoModal');
        const iframe = document.getElementById('videoIframe');
        const titleEl = document.getElementById('videoModalTitle');
        iframe.src = url;
        titleEl.innerText = title;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }
    function closeVideoModal() {
        const modal = document.getElementById('videoModal');
        const iframe = document.getElementById('videoIframe');
        iframe.src = '';
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeVideoModal();
    });
</script>

<?php include 'inc/footer.php'; ?>