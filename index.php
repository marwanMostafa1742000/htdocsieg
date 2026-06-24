<?php
require_once 'inc/db.php';
require_once 'inc/functions.php';

initVisitorStats();

$lang = getCurrentLanguage();
$page_title = getSetting('site_title', 'IEGCO - Industrial Printing Solutions');
$slides = getActiveSlides();
$testimonials = getActiveTestimonials(6);
$faqs = getActiveFaqs(5);

// ====== جلب النصوص الديناميكية حسب اللغة ======
$about_text = ($lang == 'ar') 
    ? getSetting('about_text_ar', 'مجموعة IEGCO للهندسة المتكاملة هي شركة رائدة في مجال توفير طابعات الحبر الصناعي وماكينات الترميز، تخدم الأسواق المصرية والشرق أوسطية بأحدث التقنيات ودعم ما بعد البيع الاستثنائي.')
    : getSetting('about_text_en', 'Integrated Engineering Group (IEGCO) is a leading provider of industrial inkjet printers and coding machines, serving the Egyptian and Middle Eastern markets with cutting-edge technology and exceptional after-sales support.');

// ====== جلب الإحصائيات من الإعدادات ======
$stat_happy_clients = getSetting('stat_happy_clients', '1250+');
$stat_machines_installed = getSetting('stat_machines_installed', '3800+');
$stat_countries_exported = getSetting('stat_countries_exported', '28+');
$stat_support = getSetting('stat_support', '24/7');

// استخراج الأرقام من النصوص (مثلاً 1250+ → 1250)
$happy_clients_num = (int) preg_replace('/[^0-9]/', '', $stat_happy_clients);
$machines_num = (int) preg_replace('/[^0-9]/', '', $stat_machines_installed);
$countries_num = (int) preg_replace('/[^0-9]/', '', $stat_countries_exported);
$support_num = (int) preg_replace('/[^0-9]/', '', $stat_support);

// استخراج اللاحقة (مثلاً + أو /7)
$happy_suffix = str_replace($happy_clients_num, '', $stat_happy_clients);
$machines_suffix = str_replace($machines_num, '', $stat_machines_installed);
$countries_suffix = str_replace($countries_num, '', $stat_countries_exported);
$support_suffix = str_replace($support_num, '', $stat_support);

include 'inc/header.php';
?>

<!-- Hero Slider -->
<?php if (!empty($slides)): ?>
<section class="relative">
    <div class="relative h-[400px] md:h-[500px] lg:h-[600px] overflow-hidden">
        <?php foreach ($slides as $index => $slide): ?>
        <div class="slide-item absolute inset-0 transition-opacity duration-700 <?= $index === 0 ? 'opacity-100 z-10' : 'opacity-0 z-0' ?>" data-index="<?= $index ?>">
            <img src="<?= htmlspecialchars($slide['image_path']) ?>" alt="<?= htmlspecialchars($slide['title'] ?? 'Slide') ?>" class="absolute inset-0 w-full h-full object-cover">
            <div class="absolute inset-0 bg-black/60"></div>
            <div class="relative container mx-auto px-4 h-full flex flex-col items-center justify-center text-center">
                <div class="text-white max-w-4xl px-4">
                    <h1 class="text-3xl md:text-4xl lg:text-6xl font-bold mb-4 drop-shadow-lg leading-tight"><?= htmlspecialchars($slide['title'] ?? 'IEGCO') ?></h1>
                    <?php if (!empty($slide['subtitle'])): ?>
                        <p class="text-base md:text-lg lg:text-xl mb-8 drop-shadow-md leading-relaxed"><?= htmlspecialchars($slide['subtitle']) ?></p>
                    <?php endif; ?>
                    <a href="contact.php" 
                       class="inline-block bg-red-iegco hover:bg-red-700 text-white font-bold px-6 py-3 md:px-8 md:py-4 rounded-full text-base md:text-lg shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition duration-300">
                        <?= __('Learn More') ?> <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        <button class="slider-prev absolute left-2 md:left-4 top-1/2 -translate-y-1/2 bg-black/50 hover:bg-red-iegco text-white w-8 h-8 md:w-10 md:h-10 rounded-full z-30 transition flex items-center justify-center"><i class="fas fa-chevron-left text-sm md:text-base"></i></button>
        <button class="slider-next absolute right-2 md:right-4 top-1/2 -translate-y-1/2 bg-black/50 hover:bg-red-iegco text-white w-8 h-8 md:w-10 md:h-10 rounded-full z-30 transition flex items-center justify-center"><i class="fas fa-chevron-right text-sm md:text-base"></i></button>
        <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2 z-30">
            <?php foreach ($slides as $index => $slide): ?>
            <button class="slider-dot w-2 h-2 md:w-3 md:h-3 rounded-full bg-white/50 hover:bg-white transition <?= $index === 0 ? 'bg-white w-4 md:w-6' : '' ?>" data-index="<?= $index ?>"></button>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- About Section -->
<section class="py-12 md:py-16 bg-white">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-2xl md:text-3xl lg:text-4xl font-bold text-red-iegco"><?= __('About Us') ?></h2>
        <div class="w-16 md:w-20 h-1 bg-red-iegco mx-auto my-3 md:my-4"></div>
        <p class="text-gray-700 text-base md:text-lg max-w-3xl mx-auto leading-relaxed">
            <?= $about_text ?>
        </p>
    </div>
</section>

<!-- Statistics Section -->
<section class="py-12 md:py-16 bg-gray-100" id="statsSection">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 text-center">
            <div class="bg-white p-4 md:p-6 rounded-lg shadow hover:shadow-lg transition">
                <div class="text-3xl md:text-4xl font-bold text-red-iegco mb-1 md:mb-2">
                    <span class="counter" data-target="<?= $happy_clients_num ?>" data-suffix="<?= $happy_suffix ?>">0</span>
                </div>
                <div class="text-gray-700 font-semibold text-sm md:text-base"><?= __('Happy Clients') ?></div>
            </div>
            <div class="bg-white p-4 md:p-6 rounded-lg shadow hover:shadow-lg transition">
                <div class="text-3xl md:text-4xl font-bold text-red-iegco mb-1 md:mb-2">
                    <span class="counter" data-target="<?= $machines_num ?>" data-suffix="<?= $machines_suffix ?>">0</span>
                </div>
                <div class="text-gray-700 font-semibold text-sm md:text-base"><?= __('Machines Installed') ?></div>
            </div>
            <div class="bg-white p-4 md:p-6 rounded-lg shadow hover:shadow-lg transition">
                <div class="text-3xl md:text-4xl font-bold text-red-iegco mb-1 md:mb-2">
                    <span class="counter" data-target="<?= $countries_num ?>" data-suffix="<?= $countries_suffix ?>">0</span>
                </div>
                <div class="text-gray-700 font-semibold text-sm md:text-base"><?= __('Countries Exported') ?></div>
            </div>
            <div class="bg-white p-4 md:p-6 rounded-lg shadow hover:shadow-lg transition">
                <div class="text-3xl md:text-4xl font-bold text-red-iegco mb-1 md:mb-2">
                    <span class="counter" data-target="<?= $support_num ?>" data-suffix="<?= $support_suffix ?>">0</span>
                </div>
                <div class="text-gray-700 font-semibold text-sm md:text-base"><?= __('Technical Support') ?></div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<?php if (!empty($testimonials)): ?>
<section class="py-12 md:py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-8 md:mb-10">
            <h2 class="text-2xl md:text-3xl lg:text-4xl font-bold text-red-iegco"><?= __('What Our Clients Say About IEGCO') ?></h2>
            <div class="w-16 md:w-20 h-1 bg-red-iegco mx-auto mt-2 md:mt-3 mb-3 md:mb-4"></div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6">
            <?php foreach ($testimonials as $t): ?>
            <div class="bg-gray-50 p-4 md:p-5 rounded-lg shadow hover:shadow-md transition">
                <div class="text-yellow-400 mb-2 text-sm md:text-base"><?php for ($i=1; $i<=5; $i++): echo $i <= $t['rating'] ? '★' : '☆'; endfor; ?></div>
                <p class="text-gray-600 italic text-sm md:text-base mb-3">“<?= htmlspecialchars(substr($t['content'], 0, 120)) ?>”</p>
                <h4 class="font-bold mt-2 text-base md:text-lg"><?= htmlspecialchars($t['client_name']) ?></h4>
                <p class="text-sm text-gray-500"><?= htmlspecialchars($t['client_position'] ?? '') ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- FAQ Section -->
<?php if (!empty($faqs)): ?>
<section class="py-12 md:py-16 bg-gray-100">
    <div class="container mx-auto px-4 max-w-3xl">
        <div class="text-center mb-8 md:mb-10">
            <h2 class="text-2xl md:text-3xl lg:text-4xl font-bold text-red-iegco"><?= __('FAQ') ?></h2>
            <div class="w-16 md:w-20 h-1 bg-red-iegco mx-auto mt-2 md:mt-3 mb-3 md:mb-4"></div>
        </div>
        <div class="space-y-3 md:space-y-4">
            <?php foreach ($faqs as $faq): ?>
            <div class="bg-white rounded-lg shadow hover:shadow-md transition">
                <button class="faq-btn w-full text-left p-3 md:p-4 font-semibold flex justify-between items-center hover:bg-gray-50 transition text-sm md:text-base">
                    <span class="pr-2"><?= htmlspecialchars($faq['question']) ?></span>
                    <i class="fas fa-chevron-down text-red-iegco transition-transform duration-300 flex-shrink-0 ml-2"></i>
                </button>
                <div class="faq-answer hidden p-3 md:p-4 pt-0 text-gray-600 border-t text-sm md:text-base leading-relaxed"><?= nl2br(htmlspecialchars($faq['answer'])) ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // ====== السلايدر ======
    const slides = document.querySelectorAll('.slide-item');
    if (slides.length) {
        let current = 0, interval;
        const showSlide = (index) => {
            slides.forEach((s, i) => { s.style.opacity = i===index ? '1' : '0'; s.style.zIndex = i===index ? '10' : '0'; });
            document.querySelectorAll('.slider-dot').forEach((dot, i) => {
                if (i===index) { dot.classList.add('bg-white', 'w-4 md:w-6'); dot.classList.remove('bg-white/50', 'w-2 md:w-3'); }
                else { dot.classList.remove('bg-white', 'w-4 md:w-6'); dot.classList.add('bg-white/50', 'w-2 md:w-3'); }
            });
            current = index; resetInterval();
        };
        const next = () => { let n = (current+1)%slides.length; showSlide(n); };
        const prev = () => { let p = (current-1+slides.length)%slides.length; showSlide(p); };
        const resetInterval = () => { if(interval) clearInterval(interval); interval = setInterval(next, 5000); };
        document.querySelector('.slider-prev')?.addEventListener('click', () => { prev(); resetInterval(); });
        document.querySelector('.slider-next')?.addEventListener('click', () => { next(); resetInterval(); });
        document.querySelectorAll('.slider-dot').forEach(dot => dot.addEventListener('click', (e) => { let idx = parseInt(e.target.dataset.index); showSlide(idx); resetInterval(); }));
        resetInterval();
    }
    
    // ====== الأسئلة الشائعة ======
    document.querySelectorAll('.faq-btn').forEach(btn => btn.addEventListener('click', () => { 
        btn.nextElementSibling.classList.toggle('hidden'); 
        btn.querySelector('i').classList.toggle('rotate-180'); 
    }));
    
    // ====== عداد الأرقام (Counter Animation) ======
    const counters = document.querySelectorAll('.counter');
    
    // دالة لبدء العداد عند ظهوره في الشاشة
    const startCounter = (counter) => {
        const target = parseInt(counter.dataset.target);
        const suffix = counter.dataset.suffix || '';
        const duration = 2000; // 2 ثانية
        const step = Math.max(1, Math.floor(target / 60)); // 60 خطوة
        
        let current = 0;
        const increment = () => {
            current += step;
            if (current >= target) {
                counter.textContent = target + suffix;
                return;
            }
            counter.textContent = current + suffix;
            requestAnimationFrame(increment);
        };
        
        // نبدأ العد بعد تأخير بسيط
        setTimeout(() => {
            increment();
        }, 300);
    };
    
    // مراقبة ظهور العدادات في الشاشة
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const counter = entry.target;
                // نتأكد إنه لم يبدء العد قبل كده
                if (!counter.classList.contains('counted')) {
                    counter.classList.add('counted');
                    startCounter(counter);
                }
            }
        });
    }, { threshold: 0.3 });
    
    counters.forEach(counter => {
        observer.observe(counter);
    });
});
</script>

<?php include 'inc/footer.php'; ?>