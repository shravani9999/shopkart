<?php
require_once __DIR__ . '/includes/init.php';

$slug    = isset($_GET['slug']) ? trim((string) $_GET['slug']) : '';
$product = $slug !== '' ? Product::findBySlug($slug) : null;

if ($product === null) {
    http_response_code(404);
    $pageTitle = 'Product not found';
    require __DIR__ . '/includes/header.php';
    echo '<div class="empty-state"><h3>Product not found</h3><p><a href="' . url('/') . '">Back to shop</a></p></div>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$pageTitle = $product->name . ' - ' . SITE_NAME;
require __DIR__ . '/includes/header.php';
?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= url('/') ?>">Home</a></li>
        <li class="breadcrumb-item"><a href="<?= url('/?cat=' . urlencode($product->category)) ?>"><?= e($product->category) ?></a></li>
        <li class="breadcrumb-item active"><?= e($product->name) ?></li>
    </ol>
</nav>

<div class="row g-4">
    <div class="col-md-5">
        <?php if ($product->image): ?>
            <img src="<?= e(UPLOAD_URL . '/' . $product->image) ?>" class="img-fluid rounded shadow-sm" alt="<?= e($product->name) ?>">
        <?php else: ?>
            <div class="bg-light rounded text-center py-5 text-muted">No image available</div>
        <?php endif; ?>
    </div>
    <div class="col-md-7">
        <h2><?= e($product->name) ?></h2>
        <p class="text-muted mb-2"><?= e($product->category) ?></p>
        <div class="product-price fs-3 mb-3"><?= format_money($product->price) ?></div>
        <p><?= nl2br(e($product->description)) ?></p>

        <p class="<?= $product->stock > 0 ? 'text-success' : 'text-danger' ?>">
            <?= $product->stock > 0 ? "In stock ({$product->stock} available)" : 'Out of stock' ?>
        </p>

        <?php if ($product->stock > 0): ?>
            <div class="d-flex align-items-center gap-2">
                <label class="form-label mb-0">Qty</label>
                <input type="number" id="qty" class="form-control" style="width: 90px" value="1" min="1" max="<?= $product->stock ?>">
                <button class="btn btn-primary"
                        data-add-to-cart="<?= $product->id ?>"
                        data-endpoint="<?= url('ajax/add_to_cart.php') ?>"
                        onclick="this.dataset.quantity = document.getElementById('qty').value">
                    Add to cart
                </button>
                <a href="<?= url('cart.php') ?>" class="btn btn-outline-secondary">Go to cart</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
