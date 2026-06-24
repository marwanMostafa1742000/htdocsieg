<?php
require_once 'inc/db.php';
require_once 'inc/functions.php';

initVisitorStats();

$lang = getCurrentLanguage();
$page_title = ($lang == 'ar') ? 'أضف رأيك' : 'Submit Your Testimonial';

$success = '';
$error = '';

// ====== معالجة إرسال الرأي ======
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_testimonial'])) {
    $name = trim($_POST['name'] ?? '');
    $position = trim($_POST['position'] ?? '');
    $company = trim($_POST['company'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $rating = (int)($_POST['rating'] ?? 5);
    
    if (empty($name) || empty($content)) {
        $error = ($lang == 'ar') ? 'يرجى ملء جميع الحقول المطلوبة' : 'Please fill all required fields';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO testimonials (client_name, client_position, client_company, content, rating, status, `order`, lang, created_at) VALUES (?, ?, ?, ?, ?, 0, 0, ?, NOW())");
            if ($stmt->execute([$name, $position, $company, $content, $rating, $lang])) {
                $success = ($lang == 'ar') ? 'تم إرسال رأيك بنجاح، سيتم مراجعته قريباً' : 'Your testimonial has been submitted successfully, it will be reviewed soon.';
                $_POST = [];
            } else {
                $error = ($lang == 'ar') ? 'حدث خطأ، حاول مرة أخرى' : 'An error occurred, please try again';
            }
        } catch (PDOException $e) {
            $error = ($lang == 'ar') ? 'حدث خطأ في قاعدة البيانات' : 'Database error';
        }
    }
}

include 'inc/header.php';
?>

<style>
    .testimonial-form {
        max-width: 700px;
        margin: 0 auto;
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        padding: 32px;
    }
    .testimonial-form h2 {
        font-size: 24px;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 8px;
        text-align: center;
    }
    .testimonial-form .subtitle {
        text-align: center;
        color: #6b7280;
        margin-bottom: 24px;
        font-size: 15px;
    }
    .form-group {
        margin-bottom: 18px;
    }
    .form-group label {
        display: block;
        font-weight: 600;
        color: #374151;
        margin-bottom: 4px;
        font-size: 14px;
    }
    .form-group label .required {
        color: #E31E24;
        margin-left: 2px;
    }
    .form-group input,
    .form-group textarea,
    .form-group select {
        width: 100%;
        padding: 10px 14px;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        font-size: 14px;
        transition: border-color 0.3s;
        font-family: inherit;
    }
    .form-group input:focus,
    .form-group textarea:focus,
    .form-group select:focus {
        border-color: #E31E24;
        outline: none;
        box-shadow: 0 0 0 3px rgba(227,30,36,0.1);
    }
    .form-group textarea {
        min-height: 120px;
        resize: vertical;
    }
    .rating-stars {
        display: flex;
        gap: 8px;
        font-size: 30px;
        cursor: pointer;
        direction: ltr;
    }
    .rating-stars .star {
        color: #d1d5db;
        transition: color 0.3s;
        cursor: pointer;
    }
    .rating-stars .star.active {
        color: #f59e0b;
    }
    .rating-stars .star:hover {
        color: #f59e0b;
    }
    .btn-submit {
        width: 100%;
        background: #E31E24;
        color: white;
        border: none;
        padding: 14px;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s;
    }
    .btn-submit:hover {
        background: #c41e22;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(227,30,36,0.3);
    }
    .alert-success {
        background: #d1fae5;
        border-left: 4px solid #10b981;
        color: #065f46;
        padding: 14px 18px;
        border-radius: 10px;
        margin-bottom: 20px;
    }
    .alert-error {
        background: #fee2e2;
        border-left: 4px solid #ef4444;
        color: #991b1b;
        padding: 14px 18px;
        border-radius: 10px;
        margin-bottom: 20px;
    }
    .back-link {
        display: inline-block;
        margin-top: 16px;
        color: #E31E24;
        text-decoration: none;
        font-weight: 600;
    }
    .back-link:hover {
        text-decoration: underline;
    }
</style>

<div class="container mx-auto px-4 py-12">
    <div class="testimonial-form">
        <h2><?= ($lang == 'ar') ? 'شاركنا رأيك' : 'Share Your Feedback' ?></h2>
        <p class="subtitle"><?= ($lang == 'ar') ? 'رأيك يهمنا ويساعدنا في تحسين خدماتنا' : 'Your feedback matters and helps us improve our services' ?></p>

        <?php if ($success): ?>
        <div class="alert-success">
            <i class="fas fa-check-circle mr-2"></i> <?= $success ?>
        </div>
        <div class="text-center">
            <a href="testimonials.php" class="back-link">
                <i class="fas fa-arrow-left mr-1"></i> <?= ($lang == 'ar') ? 'العودة لآراء العملاء' : 'Back to Testimonials' ?>
            </a>
        </div>
        <?php else: ?>
        
        <?php if ($error): ?>
        <div class="alert-error">
            <i class="fas fa-exclamation-circle mr-2"></i> <?= $error ?>
        </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label><?= ($lang == 'ar') ? 'الاسم الكامل' : 'Full Name' ?> <span class="required">*</span></label>
                <input type="text" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required placeholder="<?= ($lang == 'ar') ? 'أدخل اسمك' : 'Enter your name' ?>">
            </div>
            
            <div class="form-group">
                <label><?= ($lang == 'ar') ? 'المسمى الوظيفي' : 'Job Title' ?></label>
                <input type="text" name="position" value="<?= htmlspecialchars($_POST['position'] ?? '') ?>" placeholder="<?= ($lang == 'ar') ? 'مثال: مدير المصنع' : 'Example: Factory Manager' ?>">
            </div>
            
            <div class="form-group">
                <label><?= ($lang == 'ar') ? 'اسم الشركة' : 'Company Name' ?></label>
                <input type="text" name="company" value="<?= htmlspecialchars($_POST['company'] ?? '') ?>" placeholder="<?= ($lang == 'ar') ? 'أدخل اسم شركتك' : 'Enter your company name' ?>">
            </div>
            
            <div class="form-group">
                <label><?= ($lang == 'ar') ? 'تقييمك' : 'Your Rating' ?></label>
                <div class="rating-stars" id="ratingStars">
                    <span class="star active" data-value="1">★</span>
                    <span class="star active" data-value="2">★</span>
                    <span class="star active" data-value="3">★</span>
                    <span class="star active" data-value="4">★</span>
                    <span class="star active" data-value="5">★</span>
                </div>
                <input type="hidden" name="rating" id="ratingInput" value="5">
                <small class="text-gray-400 text-xs"><?= ($lang == 'ar') ? 'اضغط على النجوم لتغيير التقييم' : 'Click on stars to change rating' ?></small>
            </div>
            
            <div class="form-group">
                <label><?= ($lang == 'ar') ? 'رأيك' : 'Your Review' ?> <span class="required">*</span></label>
                <textarea name="content" required placeholder="<?= ($lang == 'ar') ? 'شاركنا تجربتك مع IEGCO...' : 'Share your experience with IEGCO...' ?>"><?= htmlspecialchars($_POST['content'] ?? '') ?></textarea>
            </div>
            
            <button type="submit" name="submit_testimonial" class="btn-submit">
                <i class="fas fa-paper-plane mr-2"></i> <?= ($lang == 'ar') ? 'إرسال رأيك' : 'Submit Your Review' ?>
            </button>
        </form>
        
        <div class="text-center mt-4">
            <a href="testimonials.php" class="back-link">
                <i class="fas fa-arrow-left mr-1"></i> <?= ($lang == 'ar') ? 'العودة لآراء العملاء' : 'Back to Testimonials' ?>
            </a>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
// ====== نظام التقييم بالنجوم ======
document.addEventListener('DOMContentLoaded', function() {
    const stars = document.querySelectorAll('#ratingStars .star');
    const ratingInput = document.getElementById('ratingInput');
    
    stars.forEach(star => {
        star.addEventListener('click', function() {
            const value = parseInt(this.dataset.value);
            ratingInput.value = value;
            
            stars.forEach(s => {
                const starValue = parseInt(s.dataset.value);
                if (starValue <= value) {
                    s.classList.add('active');
                } else {
                    s.classList.remove('active');
                }
            });
        });
        
        star.addEventListener('mouseenter', function() {
            const value = parseInt(this.dataset.value);
            stars.forEach(s => {
                const starValue = parseInt(s.dataset.value);
                if (starValue <= value) {
                    s.style.color = '#f59e0b';
                } else {
                    s.style.color = '#d1d5db';
                }
            });
        });
        
        star.addEventListener('mouseleave', function() {
            const currentRating = parseInt(ratingInput.value);
            stars.forEach(s => {
                const starValue = parseInt(s.dataset.value);
                if (starValue <= currentRating) {
                    s.style.color = '#f59e0b';
                } else {
                    s.style.color = '#d1d5db';
                }
            });
        });
    });
});
</script>

<?php include 'inc/footer.php'; ?>