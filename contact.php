<?php
require_once 'inc/db.php';
require_once 'inc/functions.php';

$page_title = getCurrentLanguage() == 'ar' ? 'اتصل بنا - IEGCO' : 'Contact Us - IEGCO';
$page_description = getCurrentLanguage() == 'ar' ? 'تواصل مع فريق IEGCO للحصول على استشارة مجانية' : 'Contact IEGCO team for a free consultation';
include 'inc/header.php';
?>
<section class="py-16 px-4">
    <div class="container mx-auto max-w-6xl">
        <h1 class="text-4xl font-bold mb-8 text-industrial-red text-center"><?= __('Contact Us') ?></h1>
        <?php if(isset($_GET['success'])): ?>
            <div class="bg-green-100 text-green-700 p-4 rounded mb-4 text-center"><?= __('Message sent successfully') ?></div>
        <?php endif; ?>
        <div class="grid md:grid-cols-2 gap-12">
            <div>
                <form action="submit_contact.php" method="POST" class="space-y-4">
                    <input type="text" name="name" placeholder="<?= __('Your Name') ?>" class="w-full p-3 border rounded-lg" required>
                    <input type="email" name="email" placeholder="<?= __('Your Email') ?>" class="w-full p-3 border rounded-lg" required>
                    <input type="tel" name="phone" placeholder="<?= __('Your Phone') ?>" class="w-full p-3 border rounded-lg">
                    <textarea name="message" rows="5" placeholder="<?= __('Your Message') ?>" class="w-full p-3 border rounded-lg"></textarea>
                    <button type="submit" class="bg-industrial-red text-white px-6 py-3 rounded-lg hover:bg-red-700"><?= __('Send') ?></button>
                </form>
            </div>
            <div>
                <div class="bg-gray-100 p-6 rounded-lg">
                    <h3 class="text-xl font-bold mb-4"><?= __('Contact Info') ?></h3>
                    <p><i class="fas fa-phone ml-2"></i> <a href="tel:01220997663">01220997663</a></p>
                    <p><i class="fas fa-envelope ml-2"></i> <a href="mailto:info@iegco.com">info@iegco.com</a></p>
                    <p><i class="fab fa-whatsapp ml-2"></i> <a href="https://wa.me/201220997663?text=<?= urlencode('مرحباً، أود الاستفسار عن منتجاتكم') ?>" target="_blank">WhatsApp</a></p>
                    <p><i class="fas fa-map-marker-alt ml-2"></i> مدينة 15 مايو - المنطقة الصناعية - مجاورة 27 - القاهرة - مصر</p>
                </div>
                <div class="mt-6">
                    <!-- الخريطة الجديدة (محدثة) -->
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3461.646924508353!2d31.382988076318334!3d29.816743175038976!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x145833eb48cab5e9%3A0xa02200ae006d656!2sIEGco%20for%20Engineering%20Industries%20%5BIntegrated%20Engineering%20Group%5D!5e0!3m2!1sen!2sus!4v1781082437816!5m2!1sen!2sus" 
                            width="100%" 
                            height="350" 
                            style="border:0; border-radius: 0.5rem;" 
                            allowfullscreen="" 
                            loading="lazy" 
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </div>
</section>
<?php include 'inc/footer.php'; ?>