<?php
require_once 'inc/db.php';
require_once 'inc/functions.php';

$page_title = getCurrentLanguage() == 'ar' ? 'من نحن - IEGCO' : 'About Us - IEGCO';
$page_description = getCurrentLanguage() == 'ar' ? 'تعرف على شركة IEGCO الرائدة في حلول الطباعة الصناعية' : 'Learn about IEGCO, leading provider of industrial printing solutions';
include 'inc/header.php';
?>
<section class="py-16 px-4 bg-white">
    <div class="container mx-auto">
        <h1 class="text-4xl font-bold mb-8 text-industrial-red text-center"><?= __('About Us') ?></h1>
        <div class="grid md:grid-cols-2 gap-12">
            <div>
                <?= getPageContent('about', 'main_text') ?>
                <h2 class="text-2xl font-bold mt-6 text-industrial-red"><?= __('Our Vision') ?></h2>
                <?= getPageContent('about', 'vision') ?>
                <h2 class="text-2xl font-bold mt-6 text-industrial-red"><?= __('Our Mission') ?></h2>
                <?= getPageContent('about', 'mission') ?>
            </div>
            <div>
                <img src="<?= htmlspecialchars(getPageContent('about', 'image', 'assets/images/factory-placeholder.jpg')) ?>" class="rounded-lg shadow-lg w-full" alt="IEGCO Factory">
            </div>
        </div>
    </div>
</section>
<?php include 'inc/footer.php'; ?>