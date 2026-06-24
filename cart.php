<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/inc/db.php';
require_once __DIR__ . '/inc/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$lang = getCurrentLanguage();
$page_title = ($lang == 'ar') ? 'سلة المشتريات' : 'Shopping Cart';

$cart = $_SESSION['cart'] ?? [];
$total = 0;
if (is_array($cart)) {
    foreach ($cart as $item) {
        $total += ($item['price'] ?? 0) * $item['quantity'];
    }
}

$site_url = '/php/htdocsiegco/';
include 'inc/header.php';
?>

<div class="container mx-auto px-4 py-12 max-w-4xl">
    <h1 class="text-3xl md:text-4xl font-bold text-center text-industrial-red mb-8">
        <?= __('Shopping Cart') ?>
    </h1>

    <?php if (empty($cart)): ?>
    <div class="text-center py-12 bg-white rounded-2xl shadow-lg">
        <i class="fas fa-shopping-cart text-6xl text-gray-300 mb-4"></i>
        <p class="text-gray-500 text-lg"><?= __('Your cart is empty.') ?></p>
        <a href="products.php" style="display:inline-block; background-color:#E31E24; color:#FFFFFF; font-weight:bold; padding:12px 24px; border:none; border-radius:50px; font-size:16px; text-decoration:none; cursor:pointer; margin-top:16px;">
            <i class="fas fa-arrow-left mr-2"></i> <?= __('Continue Shopping') ?>
        </a>
    </div>
    <?php else: ?>
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600"><?= __('Product') ?></th>
                        <th class="px-4 py-3 text-center text-sm font-semibold text-gray-600"><?= __('Price') ?></th>
                        <th class="px-4 py-3 text-center text-sm font-semibold text-gray-600"><?= __('Quantity') ?></th>
                        <th class="px-4 py-3 text-center text-sm font-semibold text-gray-600"><?= __('Total') ?></th>
                        <th class="px-4 py-3 text-center text-sm font-semibold text-gray-600"><?= __('Action') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cart as $id => $item): ?>
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-4 py-3 flex items-center gap-3">
                            <?php 
                            $img_url = '';
                            if (!empty($item['image'])) {
                                $full_check = $_SERVER['DOCUMENT_ROOT'] . '/php/htdocsiegco/' . $item['image'];
                                if (file_exists($full_check)) {
                                    $img_url = $site_url . $item['image'];
                                }
                            }
                            ?>
                            <?php if ($img_url): ?>
                            <img src="<?= $img_url ?>" class="w-12 h-12 object-cover rounded-lg">
                            <?php else: ?>
                            <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-image text-gray-300"></i>
                            </div>
                            <?php endif; ?>
                            <span class="font-medium"><?= htmlspecialchars($item['name']) ?></span>
                        </td>
                        <td class="px-4 py-3 text-center"><?= number_format($item['price'] ?? 0, 2) ?> <?= __('EGP') ?></td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <button onclick="updateCart(<?= $id ?>, -1)" style="background-color:#E31E24; color:#FFFFFF; font-weight:bold; width:32px; height:32px; border:none; border-radius:50%; font-size:18px; cursor:pointer;">-</button>
                                <span class="font-bold min-w-[30px] text-center"><?= $item['quantity'] ?></span>
                                <button onclick="updateCart(<?= $id ?>, 1)" style="background-color:#E31E24; color:#FFFFFF; font-weight:bold; width:32px; height:32px; border:none; border-radius:50%; font-size:18px; cursor:pointer;">+</button>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-center font-bold"><?= number_format(($item['price'] ?? 0) * $item['quantity'], 2) ?> <?= __('EGP') ?></td>
                        <td class="px-4 py-3 text-center">
                            <button onclick="removeFromCart(<?= $id ?>)" style="background-color:#E31E24; color:#FFFFFF; font-weight:bold; padding:6px 12px; border:none; border-radius:8px; font-size:14px; cursor:pointer;">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot class="bg-gray-50 border-t">
                    <tr>
                        <td colspan="3" class="px-4 py-3 text-right font-bold"><?= __('Total') ?></td>
                        <td class="px-4 py-3 text-center font-bold text-industrial-red text-xl"><?= number_format($total, 2) ?> <?= __('EGP') ?></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
        <div class="p-4 flex flex-wrap gap-4 justify-between items-center">
            <a href="products.php" style="color:#E31E24; font-weight:bold; text-decoration:none;">
                <i class="fas fa-arrow-left mr-1"></i> <?= __('Continue Shopping') ?>
            </a>
            <div class="flex gap-3">
                <button onclick="clearCart()" style="background-color:#E31E24; color:#FFFFFF; font-weight:bold; padding:8px 20px; border:none; border-radius:50px; font-size:14px; cursor:pointer;">
                    <i class="fas fa-trash mr-1"></i> <?= __('Clear Cart') ?>
                </button>
                <a href="checkout.php" style="background-color:#E31E24; color:#FFFFFF; font-weight:bold; padding:10px 24px; border:none; border-radius:50px; font-size:16px; text-decoration:none; cursor:pointer; display:inline-block;">
                    <i class="fas fa-credit-card mr-2"></i> <?= __('Proceed to Checkout') ?>
                </a>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
function updateCart(productId, change) {
    fetch('cart-update.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'product_id=' + productId + '&change=' + change
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('<?= __('Failed to update cart.') ?>');
        }
    })
    .catch(() => alert('<?= __('An error occurred.') ?>'));
}

function removeFromCart(productId) {
    if (confirm('<?= __('Are you sure you want to remove this item?') ?>')) {
        fetch('cart-update.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'product_id=' + productId + '&change=0'
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('<?= __('Failed to remove item.') ?>');
            }
        })
        .catch(() => alert('<?= __('An error occurred.') ?>'));
    }
}

function clearCart() {
    if (confirm('<?= __('Are you sure you want to clear your cart?') ?>')) {
        fetch('cart-clear.php', { method: 'POST' })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('<?= __('Failed to clear cart.') ?>');
            }
        })
        .catch(() => alert('<?= __('An error occurred.') ?>'));
    }
}
</script>

<?php include 'inc/footer.php'; ?>