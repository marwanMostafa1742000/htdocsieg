<?php
require_once 'inc/db.php';
require_once 'inc/functions.php';

initVisitorStats();

$lang = getCurrentLanguage();
$page_title = ($lang == 'ar') ? 'المنتجات' : 'Products';

// ====== جلب المنتجات ======
$products = [];
try {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE lang = ? ORDER BY id DESC");
    $stmt->execute([$lang]);
    $products = $stmt->fetchAll();
    if (empty($products)) {
        $stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
        $products = $stmt->fetchAll();
    }
} catch (PDOException $e) {
    $products = [];
}

// ====== التحقق من وجود عمود price ======
try {
    $pdo->query("SELECT price FROM products LIMIT 1");
    $has_price = true;
} catch (PDOException $e) {
    $has_price = false;
}

// ====== مسار الموقع ======
$site_url = '/php/htdocsiegco/';

include 'inc/header.php';
?>

<div class="container mx-auto px-4 py-12">
    <h1 class="text-3xl md:text-4xl font-bold text-center text-industrial-red mb-4">
        <?= __('Our Products') ?>
    </h1>
    <p class="text-center text-gray-600 mb-8 max-w-2xl mx-auto">
        <?= __('Discover our wide range of industrial printing and coding solutions.') ?>
    </p>

    <?php if (empty($products)): ?>
    <div class="text-center py-12 bg-white rounded-2xl shadow-lg">
        <i class="fas fa-box-open text-6xl text-gray-300 mb-4"></i>
        <p class="text-gray-500 text-lg"><?= __('No products available yet.') ?></p>
        <?php if (isAdmin()): ?>
        <a href="admin/products.php" style="display:inline-block; background-color:#E31E24; color:#FFFFFF; font-weight:bold; padding:10px 24px; border:none; border-radius:50px; font-size:14px; text-decoration:none; cursor:pointer; margin-top:12px;">
            <i class="fas fa-plus mr-2"></i> <?= __('Add Product') ?>
        </a>
        <?php endif; ?>
    </div>
    <?php else: ?>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        <?php foreach ($products as $product): ?>
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100">
            <?php 
            // ====== معالجة الصورة ======
            $image_url = '';
            $has_image = false;
            
            if (!empty($product['image'])) {
                // إذا كان المسار يبدأ بـ assets/ أو uploads/ نضيف /php/htdocsiegco/ في البداية
                $image_path = $product['image'];
                
                // التحقق من وجود الملف
                $full_check = $_SERVER['DOCUMENT_ROOT'] . '/php/htdocsiegco/' . $image_path;
                
                // تجربة مسارات مختلفة
                $paths_to_try = [
                    $_SERVER['DOCUMENT_ROOT'] . '/php/htdocsiegco/' . $image_path,
                    $_SERVER['DOCUMENT_ROOT'] . '/' . $image_path,
                    $image_path
                ];
                
                foreach ($paths_to_try as $path) {
                    if (file_exists($path)) {
                        $has_image = true;
                        // بناء المسار الصحيح للعرض
                        if (strpos($image_path, 'http://') === 0 || strpos($image_path, 'https://') === 0) {
                            $image_url = $image_path;
                        } else {
                            // إزالة أي / في البداية
                            $clean_path = ltrim($image_path, '/');
                            $image_url = '/php/htdocsiegco/' . $clean_path;
                        }
                        break;
                    }
                }
            }
            ?>
            <?php if ($has_image): ?>
            <img src="<?= $image_url ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="w-full h-48 object-cover">
            <?php else: ?>
            <div class="w-full h-48 bg-gray-200 flex items-center justify-center text-gray-400">
                <i class="fas fa-image text-4xl"></i>
            </div>
            <?php endif; ?>
            <div class="p-4">
                <h3 class="text-lg font-bold text-gray-800 mb-1"><?= htmlspecialchars($product['name']) ?></h3>
                <p class="text-sm text-gray-600 mb-2 line-clamp-2"><?= htmlspecialchars(substr($product['description'] ?? '', 0, 80)) ?>...</p>
                <?php if ($has_price && !empty($product['price'])): ?>
                <p class="text-industrial-red font-bold text-xl mb-3"><?= number_format($product['price'], 2) ?> <?= __('EGP') ?></p>
                <?php endif; ?>
                <div class="flex flex-wrap gap-2">
                    <a href="product-details.php?id=<?= $product['id'] ?>" style="flex:1; text-align:center; background-color:#E31E24; color:#FFFFFF; font-weight:bold; padding:8px 12px; border:none; border-radius:8px; font-size:13px; text-decoration:none; cursor:pointer;">
                        <i class="fas fa-eye mr-1"></i> <?= __('View') ?>
                    </a>
                    <button onclick="addToCart(<?= $product['id'] ?>)" style="flex:1; text-align:center; background-color:#E31E24; color:#FFFFFF; font-weight:bold; padding:8px 12px; border:none; border-radius:8px; font-size:13px; cursor:pointer;">
                        <i class="fas fa-cart-plus mr-1"></i> <?= __('Add to Cart') ?>
                    </button>
                    <a href="checkout.php?product_id=<?= $product['id'] ?>" style="flex:1; text-align:center; background-color:#E31E24; color:#FFFFFF; font-weight:bold; padding:8px 12px; border:none; border-radius:8px; font-size:13px; text-decoration:none; cursor:pointer;">
                        <i class="fas fa-bolt mr-1"></i> <?= __('Buy Now') ?>
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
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