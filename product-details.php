<?php
require_once 'inc/db.php';
require_once 'inc/functions.php';

initVisitorStats();

$lang = getCurrentLanguage();
$page_title = ($lang == 'ar') ? 'تفاصيل المنتج' : 'Product Details';

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if (!$product) {
    header('Location: products.php');
    exit;
}

try {
    $pdo->query("SELECT price FROM products LIMIT 1");
    $has_price = true;
} catch (PDOException $e) {
    $has_price = false;
}

$site_url = '/php/htdocsiegco/';
include 'inc/header.php';
?>

<div class="container mx-auto px-4 py-12">
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 p-6 md:p-8">
            <div>
                <?php 
                // ====== معالجة الصورة ======
                $image_url = '';
                $has_image = false;
                
                if (!empty($product['image'])) {
                    $image_path = $product['image'];
                    $full_check = $_SERVER['DOCUMENT_ROOT'] . '/php/htdocsiegco/' . $image_path;
                    
                    if (file_exists($full_check)) {
                        $has_image = true;
                        $image_url = '/php/htdocsiegco/' . ltrim($image_path, '/');
                    } else {
                        // تجربة مسار بديل
                        $alt_check = $_SERVER['DOCUMENT_ROOT'] . '/' . $image_path;
                        if (file_exists($alt_check)) {
                            $has_image = true;
                            $image_url = '/' . ltrim($image_path, '/');
                        }
                    }
                }
                ?>
                <?php if ($has_image): ?>
                <img src="<?= $image_url ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="w-full h-96 object-cover rounded-xl">
                <?php else: ?>
                <div class="w-full h-96 bg-gray-200 rounded-xl flex items-center justify-center text-gray-400">
                    <i class="fas fa-image text-6xl"></i>
                </div>
                <?php endif; ?>
            </div>

            <div>
                <h1 class="text-3xl font-bold text-gray-800 mb-3"><?= htmlspecialchars($product['name']) ?></h1>
                <?php if ($has_price && !empty($product['price'])): ?>
                <p class="text-industrial-red font-bold text-3xl mb-4"><?= number_format($product['price'], 2) ?> <?= __('EGP') ?></p>
                <?php endif; ?>
                <p class="text-gray-600 leading-relaxed mb-6"><?= nl2br(htmlspecialchars($product['description'] ?? '')) ?></p>

                <div class="flex flex-wrap gap-3">
                    <button onclick="addToCart(<?= $product['id'] ?>)" style="background-color:#E31E24; color:#FFFFFF; font-weight:bold; padding:12px 24px; border:none; border-radius:12px; font-size:16px; cursor:pointer;">
                        <i class="fas fa-cart-plus mr-2"></i> <?= __('Add to Cart') ?>
                    </button>
                    <a href="checkout.php?product_id=<?= $product['id'] ?>" style="background-color:#E31E24; color:#FFFFFF; font-weight:bold; padding:12px 24px; border:none; border-radius:12px; font-size:16px; text-decoration:none; cursor:pointer; display:inline-block;">
                        <i class="fas fa-bolt mr-2"></i> <?= __('Buy Now') ?>
                    </a>
                    <a href="quotation-request.php?product_id=<?= $product['id'] ?>" style="background-color:#E31E24; color:#FFFFFF; font-weight:bold; padding:12px 24px; border:none; border-radius:12px; font-size:16px; text-decoration:none; cursor:pointer; display:inline-block;">
                        <i class="fas fa-file-invoice mr-2"></i> <?= __('Request Quotation') ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function addToCart(productId) {
    fetch('cart-add.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'product_id=' + productId
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('<?= __('Product added to cart successfully!') ?>');
            updateCartCount(data.count);
        } else {
            alert('فشل إضافة المنتج: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('حدث خطأ في الاتصال بالخادم.');
    });
}

function updateCartCount(count) {
    const badge = document.getElementById('cartCount');
    const mobileBadge = document.getElementById('mobileCartCount');
    if (badge) {
        badge.textContent = count;
        if (count > 0) {
            badge.classList.remove('hidden');
        } else {
            badge.classList.add('hidden');
        }
    }
    if (mobileBadge) {
        mobileBadge.textContent = count;
    }
}

// تحديث العداد عند تحميل الصفحة
document.addEventListener('DOMContentLoaded', function() {
    fetch('cart-count.php')
        .then(response => response.json())
        .then(data => {
            if (data.count !== undefined) {
                updateCartCount(data.count);
            }
        })
        .catch(() => {});
});
</script>

<?php include 'inc/footer.php'; ?>