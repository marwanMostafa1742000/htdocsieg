<?php
require_once 'inc/db.php';
require_once 'inc/functions.php';

$page_title = __('FAQ');
include 'inc/header.php';

$faqs = getActiveFaqs();
?>
<section class="py-12 md:py-16 px-4 bg-gray-50 flex-grow">
    <div class="container mx-auto max-w-4xl">
        <div class="text-center mb-8 md:mb-12">
            <h1 class="text-3xl md:text-4xl font-bold text-industrial-red mb-2"><?= __('FAQ') ?></h1>
            <div class="w-20 h-1 bg-industrial-red mx-auto"></div>
            <p class="text-gray-600 mt-3"><?= __('Frequently asked questions about our products and services') ?></p>
        </div>

        <?php if (empty($faqs)): ?>
            <div class="bg-white rounded-xl shadow-md p-8 text-center">
                <i class="fas fa-question-circle text-5xl text-gray-300 mb-3"></i>
                <p class="text-gray-500"><?= __('No questions yet. They will be added soon.') ?></p>
            </div>
        <?php else: ?>
            <div class="space-y-4">
                <?php foreach ($faqs as $index => $f): ?>
                <div class="bg-white rounded-xl shadow-md overflow-hidden transition-all duration-200 hover:shadow-lg">
                    <button class="faq-question w-full text-left p-4 md:p-5 font-bold text-lg flex justify-between items-center hover:bg-gray-50 transition"
                            onclick="toggleFaq(this)">
                        <span class="flex items-center gap-3">
                            <span class="text-industrial-red font-bold text-xl"><?= str_pad($index + 1, 2, '0', STR_PAD_LEFT) ?>.</span>
                            <?= htmlspecialchars($f['question']) ?>
                        </span>
                        <i class="fas fa-chevron-down text-gray-400 transition-transform duration-200"></i>
                    </button>
                    <div class="faq-answer hidden p-4 md:p-5 border-t border-gray-100 bg-gray-50 text-gray-700 leading-relaxed">
                        <?= nl2br(htmlspecialchars($f['answer'])) ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<script>
function toggleFaq(btn) {
    let answer = btn.nextElementSibling;
    let icon = btn.querySelector('i');
    answer.classList.toggle('hidden');
    icon.classList.toggle('rotate-180');
}
</script>

<style>
    .faq-question { cursor: pointer; }
    .faq-answer { line-height: 1.6; }
    .rotate-180 { transform: rotate(180deg); }
</style>

<?php include 'inc/footer.php'; ?>