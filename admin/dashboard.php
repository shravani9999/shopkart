<?php
require_once __DIR__ . '/../includes/init.php';
$activePage = 'dashboard';
require_once __DIR__ . '/_layout_top.php';
require_admin();

$pdo = Database::connection();
$productCount = (int) $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
$orderCount   = (int) $pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn();
$revenue      = (float) $pdo->query('SELECT COALESCE(SUM(total_amount), 0) FROM orders')->fetchColumn();
$lowStock     = $pdo->query('SELECT * FROM products WHERE stock < 5 ORDER BY stock')->fetchAll();
$recentOrders = $pdo->query('SELECT * FROM orders ORDER BY created_at DESC LIMIT 5')->fetchAll();

$pageTitle = 'Dashboard - ' . SITE_NAME;
?>

<h3 class="mb-4">Dashboard</h3>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card stat-card">
            <div class="card-body">
                <div class="text-muted small">Products</div>
                <div class="fs-3 fw-bold"><?= $productCount ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card">
            <div class="card-body">
                <div class="text-muted small">Orders</div>
                <div class="fs-3 fw-bold"><?= $orderCount ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card">
            <div class="card-body">
                <div class="text-muted small">Revenue</div>
                <div class="fs-3 fw-bold"><?= format_money($revenue) ?></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h6 class="text-muted text-uppercase small">Low stock alerts</h6>
                <?php if (empty($lowStock)): ?>
                    <p class="text-muted mb-0">All products have healthy stock.</p>
                <?php else: ?>
                    <ul class="list-unstyled mb-0">
                        <?php foreach ($lowStock as $p): ?>
                            <li class="d-flex justify-content-between border-bottom py-2">
                                <span><?= e($p['name']) ?></span>
                                <span class="badge bg-warning text-dark">Only <?= (int) $p['stock'] ?> left</span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h6 class="text-muted text-uppercase small">Recent orders</h6>
                <?php if (empty($recentOrders)): ?>
                    <p class="text-muted mb-0">No orders yet.</p>
                <?php else: ?>
                    <table class="table table-sm mb-0">
                        <thead><tr><th>#</th><th>Customer</th><th>Total</th><th>Status</th></tr></thead>
                        <tbody>
                            <?php foreach ($recentOrders as $o): ?>
                                <tr>
                                    <td>#<?= (int) $o['id'] ?></td>
                                    <td><?= e($o['customer_name']) ?></td>
                                    <td><?= format_money((float) $o['total_amount']) ?></td>
                                    <td><span class="badge bg-secondary"><?= e($o['status']) ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/_layout_bottom.php'; ?>
