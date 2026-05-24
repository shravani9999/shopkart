<?php
require_once __DIR__ . '/../includes/init.php';
$activePage = 'orders';
require_once __DIR__ . '/_layout_top.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'], $_POST['status'])) {
    csrf_verify();
    Order::updateStatus((int) $_POST['order_id'], (string) $_POST['status']);
    flash('success', 'Order status updated.');
    redirect(url('admin/orders.php'));
}

$orders   = Order::all();
$statuses = ['Pending', 'Confirmed', 'Shipped', 'Delivered', 'Cancelled'];

$pageTitle = 'Orders - ' . SITE_NAME;
?>

<h3 class="mb-4">Orders</h3>

<div class="card">
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead class="table-light">
                <tr><th>#</th><th>Customer</th><th>Email</th><th>Total</th><th>Date</th><th>Status</th></tr>
            </thead>
            <tbody>
            <?php foreach ($orders as $o): ?>
                <tr>
                    <td>#<?= (int) $o['id'] ?></td>
                    <td><?= e($o['customer_name']) ?></td>
                    <td><?= e($o['customer_email']) ?></td>
                    <td><?= format_money((float) $o['total_amount']) ?></td>
                    <td class="text-muted small"><?= e($o['created_at']) ?></td>
                    <td>
                        <form method="post" class="d-flex gap-2">
                            <?= csrf_field() ?>
                            <input type="hidden" name="order_id" value="<?= (int) $o['id'] ?>">
                            <select name="status" class="form-select form-select-sm">
                                <?php foreach ($statuses as $s): ?>
                                    <option <?= $s === $o['status'] ? 'selected' : '' ?>><?= e($s) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button class="btn btn-sm btn-outline-primary">Update</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($orders)): ?>
                <tr><td colspan="6" class="text-muted text-center py-4">No orders yet.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/_layout_bottom.php'; ?>
