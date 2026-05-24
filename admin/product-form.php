<?php
require_once __DIR__ . '/../includes/init.php';
$activePage = 'products';
require_once __DIR__ . '/_layout_top.php';
require_admin();

$id      = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$editing = $id > 0;
$product = $editing ? Product::find($id) : null;

if ($editing && $product === null) {
    flash('error', 'Product not found.');
    redirect(url('admin/products.php'));
}

$input = [
    'name'        => $product->name        ?? '',
    'slug'        => $product->slug        ?? '',
    'description' => $product->description ?? '',
    'price'       => $product->price       ?? '',
    'stock'       => $product->stock       ?? '',
    'category'    => $product->category    ?? 'General',
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    foreach ($input as $key => $_) {
        $input[$key] = trim((string) ($_POST[$key] ?? ''));
    }
    if ($input['slug'] === '') {
        $input['slug'] = slugify($input['name']);
    }

    if ($input['name'] === '') {
        $errors['name'] = 'Name is required.';
    }
    if (!is_numeric($input['price']) || (float) $input['price'] < 0) {
        $errors['price'] = 'Price must be a non-negative number.';
    }
    if (!ctype_digit($input['stock']) && $input['stock'] !== '0') {
        $errors['stock'] = 'Stock must be a whole number.';
    }

    $imageName = $product->image ?? null;
    if (empty($errors)) {
        try {
            $uploaded = handle_image_upload($_FILES['image'] ?? []);
            if ($uploaded !== null) {
                $imageName = $uploaded;
            }
        } catch (Throwable $e) {
            $errors['image'] = $e->getMessage();
        }
    }

    if (empty($errors)) {
        $data = [
            'name'        => $input['name'],
            'slug'        => $input['slug'],
            'description' => $input['description'],
            'price'       => (float) $input['price'],
            'stock'       => (int) $input['stock'],
            'category'    => $input['category'] ?: 'General',
        ];
        if ($imageName !== null) {
            $data['image'] = $imageName;
        }

        try {
            if ($editing) {
                Product::update($id, $data);
                flash('success', 'Product updated.');
            } else {
                Product::create($data);
                flash('success', 'Product created.');
            }
            redirect(url('admin/products.php'));
        } catch (PDOException $e) {
            $errors['_'] = 'Database error: ' . $e->getMessage();
        }
    }
}

$pageTitle = ($editing ? 'Edit product' : 'New product') . ' - ' . SITE_NAME;
?>

<h3 class="mb-4"><?= $editing ? 'Edit product' : 'New product' ?></h3>

<?php if (!empty($errors['_'])): ?>
    <div class="alert alert-danger"><?= e($errors['_']) ?></div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="card">
    <div class="card-body">
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label">Name</label>
                <input name="name" class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>" value="<?= e($input['name']) ?>">
                <?php if (isset($errors['name'])): ?><div class="invalid-feedback"><?= e($errors['name']) ?></div><?php endif; ?>
            </div>
            <div class="col-md-4">
                <label class="form-label">Slug (URL)</label>
                <input name="slug" class="form-control" value="<?= e($input['slug']) ?>" placeholder="auto-generated">
            </div>
            <div class="col-md-4">
                <label class="form-label">Category</label>
                <input name="category" class="form-control" value="<?= e($input['category']) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Price (₹)</label>
                <input name="price" class="form-control <?= isset($errors['price']) ? 'is-invalid' : '' ?>" value="<?= e((string) $input['price']) ?>">
                <?php if (isset($errors['price'])): ?><div class="invalid-feedback"><?= e($errors['price']) ?></div><?php endif; ?>
            </div>
            <div class="col-md-4">
                <label class="form-label">Stock</label>
                <input name="stock" class="form-control <?= isset($errors['stock']) ? 'is-invalid' : '' ?>" value="<?= e((string) $input['stock']) ?>">
                <?php if (isset($errors['stock'])): ?><div class="invalid-feedback"><?= e($errors['stock']) ?></div><?php endif; ?>
            </div>
            <div class="col-12">
                <label class="form-label">Description</label>
                <textarea name="description" rows="4" class="form-control"><?= e($input['description']) ?></textarea>
            </div>
            <div class="col-12">
                <label class="form-label">Product image (JPG / PNG / WEBP, max 2 MB)</label>
                <input type="file" name="image" class="form-control <?= isset($errors['image']) ? 'is-invalid' : '' ?>">
                <?php if (isset($errors['image'])): ?><div class="invalid-feedback"><?= e($errors['image']) ?></div><?php endif; ?>

                <?php if ($editing && $product->image): ?>
                    <div class="mt-2">
                        <img src="<?= e(UPLOAD_URL . '/' . $product->image) ?>" style="width:120px;border-radius:6px">
                        <p class="text-muted small mb-0">Current image - leave blank to keep.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="mt-4">
            <button class="btn btn-primary"><?= $editing ? 'Save changes' : 'Create product' ?></button>
            <a href="<?= url('admin/products.php') ?>" class="btn btn-link">Cancel</a>
        </div>
    </div>
</form>

<?php require __DIR__ . '/_layout_bottom.php'; ?>
