<?php
require_once __DIR__ . '/../includes/init.php';
$activePage = 'products';
require_once __DIR__ . '/_layout_top.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    csrf_verify();
    Product::delete((int) $_POST['delete_id']);
    flash('success', 'Product deleted.');
    redirect(url('admin/products.php'));
}

$products  = Product::all();
$pageTitle = 'Products - ' . SITE_NAME;
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Products</h3>
    <a href="<?= url('admin/product-form.php') ?>" class="btn btn-primary">+ Add product</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead class="table-light">
                <tr><th>#</th><th>Image</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th></th></tr>
            </thead>
            <tbody>
            <?php foreach ($products as $p): ?>
                <tr>
                    <td><?= $p->id ?></td>
                    <td>
                        <?php if ($p->image): ?>
                            <img src="<?= e(UPLOAD_URL . '/' . $p->image) ?>" style="width:48px;height:48px;object-fit:cover;border-radius:4px">
                        <?php else: ?>
                            <span class="text-muted small">No image</span>
                        <?php endif; ?>
                    </td>
                    <td><?= e($p->name) ?></td>
                    <td><?= e($p->category) ?></td>
                    <td><?= format_money($p->price) ?></td>
                    <td><?= $p->stock ?></td>
                    <td>
                        <a href="<?= url('admin/product-form.php?id=' . $p->id) ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
                        <form method="post" class="d-inline" onsubmit="return confirm('Delete this product?')">
                            <?= csrf_field() ?>
                            <input type="hidden" name="delete_id" value="<?= $p->id ?>">
                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($products)): ?>
                <tr><td colspan="7" class="text-muted text-center py-4">No products yet.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/_layout_bottom.php'; ?>
