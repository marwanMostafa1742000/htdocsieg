<?php
require_once 'inc/db.php';
require_once 'inc/functions.php';

$lang = getCurrentLanguage();
$page_title = ($lang == 'ar') ? 'تتبع الطلب' : 'Track Order';
include 'inc/header.php';

$order = null;
$error = null;
$order_number = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $order_number = trim($_POST['order_number'] ?? '');
    $email = trim($_POST['email'] ?? '');
    
    if (empty($order_number) || empty($email)) {
        $error = ($lang == 'ar') ? 'يرجى إدخال رقم الطلب والبريد الإلكتروني' : 'Please enter order number and email';
    } else {
        try {
            $stmt = $pdo->prepare("SELECT * FROM orders WHERE order_number = ? AND customer_email = ?");
            $stmt->execute([$order_number, $email]);
            $order = $stmt->fetch();
            
            if (!$order) {
                $error = ($lang == 'ar') ? 'لم يتم العثور على طلب بهذه البيانات' : 'No order found with these details';
            } else {
                // فك تشفير عناصر الطلب
                $items = json_decode($order['items'], true);
                if (!is_array($items)) {
                    $items = [];
                }
                $order['items_array'] = $items;
            }
        } catch (PDOException $e) {
            $error = ($lang == 'ar') ? 'حدث خطأ في قاعدة البيانات' : 'Database error';
        }
    }
}
?>

<style>
    .track-container {
        max-width: 800px;
        margin: 0 auto;
        padding: 2rem 1rem;
    }
    .track-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        border: 1px solid #e5e7eb;
        padding: 2rem;
        margin-bottom: 1.5rem;
    }
    .track-card h2 {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 1rem;
    }
    .track-card h2 i {
        color: #E31E24;
        margin-right: 0.5rem;
    }
    .form-group {
        margin-bottom: 1rem;
    }
    .form-group label {
        display: block;
        font-weight: 600;
        color: #374151;
        margin-bottom: 0.3rem;
        font-size: 0.9rem;
    }
    .form-group input {
        width: 100%;
        padding: 0.8rem 1rem;
        border: 1.5px solid #e5e7eb;
        border-radius: 10px;
        font-size: 1rem;
        transition: border-color 0.3s;
    }
    .form-group input:focus {
        border-color: #E31E24;
        outline: none;
        box-shadow: 0 0 0 3px rgba(227,30,36,0.1);
    }
    .btn-track {
        background: #E31E24;
        color: white;
        border: none;
        padding: 0.8rem 2rem;
        border-radius: 10px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        width: 100%;
    }
    .btn-track:hover {
        background: #c41e22;
        transform: translateY(-2px);
        box-shadow: 0 4px 20px rgba(227,30,36,0.3);
    }
    .status-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin: 1.5rem 0;
        padding: 0 0.5rem;
        position: relative;
    }
    .status-bar::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 10%;
        right: 10%;
        height: 3px;
        background: #e5e7eb;
        transform: translateY(-50%);
        z-index: 0;
    }
    .status-step {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.3rem;
        z-index: 1;
        flex: 1;
    }
    .status-step .step-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        border: 3px solid #e5e7eb;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.8rem;
        color: #9ca3af;
        transition: all 0.3s;
    }
    .status-step.active .step-circle {
        border-color: #E31E24;
        background: #E31E24;
        color: white;
    }
    .status-step.completed .step-circle {
        border-color: #10b981;
        background: #10b981;
        color: white;
    }
    .status-step .step-label {
        font-size: 0.7rem;
        font-weight: 600;
        color: #9ca3af;
        text-align: center;
    }
    .status-step.active .step-label,
    .status-step.completed .step-label {
        color: #1f2937;
    }
    .order-info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
        margin: 1rem 0;
    }
    .order-info-item .label {
        font-size: 0.75rem;
        font-weight: 600;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .order-info-item .value {
        font-size: 1rem;
        font-weight: 500;
        color: #1f2937;
        margin-top: 0.1rem;
    }
    .items-table {
        width: 100%;
        border-collapse: collapse;
        margin: 1rem 0;
    }
    .items-table th {
        text-align: left;
        padding: 0.75rem 0.5rem;
        background: #f9fafb;
        font-weight: 600;
        font-size: 0.8rem;
        color: #6b7280;
        text-transform: uppercase;
        border-bottom: 2px solid #e5e7eb;
    }
    .items-table td {
        padding: 0.75rem 0.5rem;
        border-bottom: 1px solid #e5e7eb;
        font-size: 0.9rem;
    }
    .items-table .total-row {
        font-weight: 700;
        font-size: 1.1rem;
    }
    .items-table .total-row td {
        border-top: 2px solid #1f2937;
        padding-top: 1rem;
    }
    .badge-status {
        display: inline-block;
        padding: 0.3rem 1rem;
        border-radius: 50px;
        font-size: 0.8rem;
        font-weight: 600;
    }
    .badge-pending { background: #fef3c7; color: #92400e; }
    .badge-processing { background: #dbeafe; color: #1e40af; }
    .badge-completed { background: #d1fae5; color: #065f46; }
    .badge-cancelled { background: #fee2e2; color: #991b1b; }
    .btn-check-another {
        display: inline-block;
        padding: 0.5rem 1.5rem;
        background: #e5e7eb;
        color: #1f2937;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.2s;
        margin-top: 0.5rem;
    }
    .btn-check-another:hover {
        background: #d1d5db;
    }
    .empty-items {
        text-align: center;
        padding: 1.5rem;
        color: #9ca3af;
    }
    @media (max-width: 768px) {
        .order-info-grid {
            grid-template-columns: 1fr;
        }
        .status-bar {
            flex-wrap: wrap;
            gap: 0.5rem;
        }
        .status-bar::before {
            display: none;
        }
        .status-step {
            flex: 1 1 45%;
        }
        .track-card {
            padding: 1rem;
        }
    }
</style>

<div class="track-container">
    
    <!-- ====== نموذج البحث ====== -->
    <div class="track-card">
        <h2><i class="fas fa-search"></i> <?= ($lang=='ar')?'تتبع طلبك':'Track Your Order' ?></h2>
        <p class="text-gray-500 text-sm mb-4">
            <?= ($lang=='ar')?'أدخل رقم الطلب والبريد الإلكتروني للتحقق من حالة طلبك':'Enter your order number and email to check the status of your order' ?>
        </p>
        
        <?php if ($error && !$order): ?>
        <div class="bg-red-50 border-r-4 border-red-500 text-red-700 p-3 rounded mb-4">
            <i class="fas fa-exclamation-circle mr-2"></i> <?= $error ?>
        </div>
        <?php endif; ?>
        
        <?php if (!$order): ?>
        <form method="POST">
            <div class="form-group">
                <label><?= ($lang=='ar')?'رقم الطلب':'Order Number' ?></label>
                <input type="text" name="order_number" placeholder="<?= ($lang=='ar')?'مثال: ORD-2024-001':'e.g. ORD-2024-001' ?>" value="<?= htmlspecialchars($order_number) ?>" required>
            </div>
            <div class="form-group">
                <label><?= __('Email') ?></label>
                <input type="email" name="email" placeholder="<?= ($lang=='ar')?'البريد الإلكتروني المستخدم في الطلب':'Email used for the order' ?>" value="<?= htmlspecialchars($email) ?>" required>
            </div>
            <button type="submit" class="btn-track">
                <i class="fas fa-truck mr-2"></i> <?= ($lang=='ar')?'تتبع الطلب':'Track Order' ?>
            </button>
        </form>
        <?php endif; ?>
    </div>

    <!-- ====== تفاصيل الطلب ====== -->
    <?php if ($order): ?>
    <div class="track-card">
        <div class="flex justify-between items-start flex-wrap gap-2">
            <h2><i class="fas fa-file-invoice"></i> <?= ($lang=='ar')?'تفاصيل الطلب':'Order Details' ?></h2>
            <span class="badge-status <?= 'badge-'.$order['status'] ?>">
                <?= ucfirst($order['status']) ?>
            </span>
        </div>
        
        <!-- ====== حالة الطلب ====== -->
        <div class="status-bar">
            <?php 
            $statuses = ['pending', 'processing', 'completed'];
            $status_labels = [
                'pending' => ($lang=='ar')?'قيد الانتظار':'Pending',
                'processing' => ($lang=='ar')?'قيد المعالجة':'Processing',
                'completed' => ($lang=='ar')?'مكتمل':'Completed'
            ];
            $current_index = array_search($order['status'], $statuses);
            if ($current_index === false) $current_index = 0;
            ?>
            <?php foreach ($statuses as $index => $status): ?>
            <div class="status-step <?= $index < $current_index ? 'completed' : ($index == $current_index ? 'active' : '') ?>">
                <div class="step-circle">
                    <?php if ($index < $current_index): ?>
                        <i class="fas fa-check"></i>
                    <?php elseif ($index == $current_index): ?>
                        <i class="fas fa-circle"></i>
                    <?php else: ?>
                        <?= $index + 1 ?>
                    <?php endif; ?>
                </div>
                <span class="step-label"><?= $status_labels[$status] ?? ucfirst($status) ?></span>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- ====== معلومات العميل ====== -->
        <div class="order-info-grid">
            <div class="order-info-item">
                <div class="label"><?= ($lang=='ar')?'رقم الطلب':'Order Number' ?></div>
                <div class="value">#<?= htmlspecialchars($order['order_number']) ?></div>
            </div>
            <div class="order-info-item">
                <div class="label"><?= ($lang=='ar')?'تاريخ الطلب':'Order Date' ?></div>
                <div class="value"><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></div>
            </div>
            <div class="order-info-item">
                <div class="label"><?= ($lang=='ar')?'الاسم':'Name' ?></div>
                <div class="value"><?= htmlspecialchars($order['customer_name']) ?></div>
            </div>
            <div class="order-info-item">
                <div class="label"><?= __('Email') ?></div>
                <div class="value"><?= htmlspecialchars($order['customer_email']) ?></div>
            </div>
            <?php if (!empty($order['customer_phone'])): ?>
            <div class="order-info-item">
                <div class="label"><?= ($lang=='ar')?'الهاتف':'Phone' ?></div>
                <div class="value"><?= htmlspecialchars($order['customer_phone']) ?></div>
            </div>
            <?php endif; ?>
            <?php if (!empty($order['address'])): ?>
            <div class="order-info-item">
                <div class="label"><?= ($lang=='ar')?'العنوان':'Address' ?></div>
                <div class="value"><?= nl2br(htmlspecialchars($order['address'])) ?></div>
            </div>
            <?php endif; ?>
        </div>

        <!-- ====== عناصر الطلب (الفاتورة) ====== -->
        <h3 class="text-lg font-bold mt-4 mb-3">
            <i class="fas fa-shopping-bag text-red-600 mr-2"></i>
            <?= ($lang=='ar')?'عناصر الطلب':'Order Items' ?>
        </h3>
        
        <?php if (empty($order['items_array'])): ?>
        <div class="empty-items">
            <i class="fas fa-box-open text-3xl mb-2 block opacity-30"></i>
            <p><?= ($lang=='ar')?'لا توجد عناصر في هذا الطلب':'No items in this order' ?></p>
        </div>
        <?php else: ?>
        <table class="items-table">
            <thead>
                <tr>
                    <th><?= ($lang=='ar')?'المنتج':'Product' ?></th>
                    <th style="text-align:center;"><?= ($lang=='ar')?'السعر':'Price' ?></th>
                    <th style="text-align:center;"><?= ($lang=='ar')?'الكمية':'Qty' ?></th>
                    <th style="text-align:right;"><?= ($lang=='ar')?'الإجمالي':'Total' ?></th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $subtotal = 0;
                foreach ($order['items_array'] as $item): 
                    $item_total = $item['price'] * $item['quantity'];
                    $subtotal += $item_total;
                ?>
                <tr>
                    <td>
                        <strong><?= htmlspecialchars($item['name'] ?? 'Product') ?></strong>
                        <?php if (!empty($item['notes'])): ?>
                        <br><span class="text-xs text-gray-400"><?= htmlspecialchars($item['notes']) ?></span>
                        <?php endif; ?>
                    </td>
                    <td style="text-align:center;"><?= number_format($item['price'], 2) ?> <?= __('EGP') ?></td>
                    <td style="text-align:center;"><?= $item['quantity'] ?></td>
                    <td style="text-align:right; font-weight:500;"><?= number_format($item_total, 2) ?> <?= __('EGP') ?></td>
                </tr>
                <?php endforeach; ?>
                <tr class="total-row">
                    <td colspan="3" style="text-align:right; font-size:1rem;">
                        <?= ($lang=='ar')?'الإجمالي':'Total' ?>
                    </td>
                    <td style="text-align:right; font-size:1.1rem; color:#E31E24;">
                        <?= number_format($subtotal, 2) ?> <?= __('EGP') ?>
                    </td>
                </tr>
                <?php if (!empty($order['notes'])): ?>
                <tr>
                    <td colspan="4" style="padding-top:0.5rem; font-size:0.85rem; color:#6b7280;">
                        <strong><?= ($lang=='ar')?'ملاحظات':'Notes' ?>:</strong> <?= htmlspecialchars($order['notes']) ?>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
        <?php endif; ?>

        <!-- ====== زر فحص طلب آخر ====== -->
        <div class="text-center mt-4">
            <a href="track-order.php" class="btn-check-another">
                <i class="fas fa-undo mr-1"></i> <?= ($lang=='ar')?'فحص طلب آخر':'Check another order' ?>
            </a>
        </div>
    </div>
    <?php endif; ?>

</div>

<?php include 'inc/footer.php'; ?>