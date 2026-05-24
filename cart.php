<?php
require_once __DIR__ . '/includes/init.php';

$items     = Cart::detailedItems();
$total     = Cart::totalAmount();
$pageTitle = 'Your cart - ' . SITE_NAME;
require __DIR__ . '/includes/header.php';
?>

<h2 class="mb-4">Your cart</h2>

<?php if (empty($items)): ?>
    <div class="empty-state">
        <h4>Your cart is empty</h4>
        <p>Browse our <a href="<?= url('/') ?>">products</a> and add something nice.</p>
    </div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table cart-table align-middle">
            <thead class="table-light">
                <tr>
                    <th colspan="2">Product</th>
                    <th>Price</th>
                    <th style="width: 130px">Quantity</th>
                    <th>Subtotal</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $row): /** @var Product $p */ $p = $row['product']; ?>
                    <tr>
                        <td>
                            <?php if ($p->image): ?>
                                <img src="<?= e(UPLOAD_URL . '/' . $p->image) ?>" alt="">
                            <?php else: ?>
                                <div class="bg-light rounded" style="width:64px;height:64px"></div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="<?= url('product.php?slug=' . urlencode($p->slug)) ?>"><?= e($p->name) ?></a>
                            <div class="text-muted small"><?= e($p->category) ?></div>
                        </td>
                        <td><?= format_money($p->price) ?></td>
                        <td>
                            <input type="number" class="form-control form-control-sm"
                                   value="<?= $row['quantity'] ?>" min="1" max="<?= $p->stock ?>"
                                   data-update-cart="<?= $p->id ?>"
                                   data-endpoint="<?= url('ajax/update_cart.php') ?>">
                        </td>
                        <td><?= format_money($row['line_total']) ?></td>
                        <td>
                            <button class="btn btn-link text-danger p-0"
                                    data-remove-from-cart="<?= $p->id ?>"
                                    data-endpoint="<?= url('ajax/remove_from_cart.php') ?>">Remove</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr class="fw-bold">
                    <td colspan="4" class="text-end">Total</td>
                    <td colspan="2"><?= format_money($total) ?></td>
                </tr>
            </tfoot>
        </table>
    </div>

    <div class="d-flex justify-content-between">
        <a href="<?= url('/') ?>" class="btn btn-outline-secondary">Continue shopping</a>
        <a href="<?= url('checkout.php') ?>" class="btn btn-primary">Proceed to checkout</a>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
