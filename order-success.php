<?php
require_once __DIR__ . '/includes/init.php';

$orderId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$order   = $orderId > 0 ? Order::find($orderId) : null;

$pageTitle = 'Order placed - ' . SITE_NAME;
require __DIR__ . '/includes/header.php';
?>

<?php if ($order === null): ?>
    <div class="empty-state">
        <h3>We couldn't find that order.</h3>
        <a href="<?= url('/') ?>" class="btn btn-primary">Back to shop</a>
    </div>
<?php else: ?>
    <div class="card">
        <div class="card-body">
            <h3 class="text-success">Thank you, <?= e($order['customer_name']) ?>!</h3>
            <p>Your order <strong>#<?= (int) $order['id'] ?></strong> has been placed successfully.</p>
            <p class="text-muted">A confirmation will be sent to <?= e($order['customer_email']) ?>.</p>

            <h6 class="mt-4">Items</h6>
            <table class="table">
                <thead><tr><th>Product</th><th>Qty</th><th>Price</th><th>Subtotal</th></tr></thead>
                <tbody>
                <?php foreach ($order['items'] as $it): ?>
                    <tr>
                        <td><?= e($it['product_name']) ?></td>
                        <td><?= (int) $it['quantity'] ?></td>
                        <td><?= format_money((float) $it['price']) ?></td>
                        <td><?= format_money((float) $it['price'] * (int) $it['quantity']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr class="fw-bold"><td colspan="3" class="text-end">Total</td><td><?= format_money((float) $order['total_amount']) ?></td></tr>
                </tfoot>
            </table>

            <a href="<?= url('/') ?>" class="btn btn-primary">Continue shopping</a>
        </div>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
