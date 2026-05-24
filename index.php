<?php
require_once __DIR__ . '/includes/init.php';

$search   = isset($_GET['q'])   ? trim((string) $_GET['q'])   : null;
$category = isset($_GET['cat']) ? trim((string) $_GET['cat']) : null;

$products   = Product::all($search, $category);
$categories = Product::categories();

$pageTitle = SITE_NAME . ' - Shop quality products online';
require __DIR__ . '/includes/header.php';
?>

<div class="row">
    <aside class="col-lg-3 mb-4">
        <div class="card">
            <div class="card-body">
                <h6 class="text-uppercase text-muted small mb-3">Categories</h6>
                <a class="d-block py-1 text-decoration-none <?= !$category ? 'fw-bold' : '' ?>"
                   href="<?= url('/') ?>">All products</a>
                <?php foreach ($categories as $cat): ?>
                    <a class="d-block py-1 text-decoration-none <?= $category === $cat ? 'fw-bold' : '' ?>"
                       href="<?= url('/?cat=' . urlencode($cat)) ?>"><?= e($cat) ?></a>
                <?php endforeach; ?>
            </div>
        </div>
    </aside>

    <section class="col-lg-9">
        <?php if ($search): ?>
            <p class="text-muted">Search results for <strong><?= e($search) ?></strong></p>
        <?php endif; ?>

        <?php if (empty($products)): ?>
            <div class="empty-state">
                <h4>No products found</h4>
                <p>Try a different search or category.</p>
            </div>
        <?php else: ?>
            <div class="row g-3">
                <?php foreach ($products as $product): ?>
                    <div class="col-md-6 col-xl-4">
                        <div class="card product-card h-100">
                            <a href="<?= url('product.php?slug=' . urlencode($product->slug)) ?>">
                                <?php if ($product->image): ?>
                                    <img src="<?= e(UPLOAD_URL . '/' . $product->image) ?>" class="card-img-top product-thumb" alt="">
                                <?php else: ?>
                                    <div class="card-img-top product-thumb d-flex align-items-center justify-content-center text-muted">No image</div>
                                <?php endif; ?>
                            </a>
                            <div class="card-body d-flex flex-column">
                                <small class="text-muted"><?= e($product->category) ?></small>
                                <h5 class="card-title mt-1">
                                    <a class="text-decoration-none text-dark"
                                       href="<?= url('product.php?slug=' . urlencode($product->slug)) ?>">
                                        <?= e($product->name) ?>
                                    </a>
                                </h5>
                                <div class="product-price mb-2"><?= format_money($product->price) ?></div>
                                <div class="mt-auto d-flex gap-2">
                                    <a href="<?= url('product.php?slug=' . urlencode($product->slug)) ?>"
                                       class="btn btn-outline-secondary btn-sm flex-grow-1">View</a>
                                    <button class="btn btn-primary btn-sm flex-grow-1"
                                            data-add-to-cart="<?= $product->id ?>"
                                            data-endpoint="<?= url('ajax/add_to_cart.php') ?>"
                                            <?= $product->stock <= 0 ? 'disabled' : '' ?>>
                                        <?= $product->stock <= 0 ? 'Sold out' : 'Add to cart' ?>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
