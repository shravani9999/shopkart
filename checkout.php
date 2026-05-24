<?php
require_once __DIR__ . '/includes/init.php';

$items = Cart::detailedItems();
$total = Cart::totalAmount();

if (empty($items)) {
    flash('error', 'Your cart is empty.');
    redirect(url('cart.php'));
}

$errors = [];
$input  = [
    'name'    => '',
    'email'   => '',
    'phone'   => '',
    'address' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    foreach ($input as $key => $_) {
        $input[$key] = trim((string) ($_POST[$key] ?? ''));
    }

    if ($input['name'] === '') {
        $errors['name'] = 'Please enter your name.';
    }
    if ($input['email'] === '' || !filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }
    if ($input['phone'] === '' || !preg_match('/^[0-9+\-\s]{7,15}$/', $input['phone'])) {
        $errors['phone'] = 'Please enter a valid phone number.';
    }
    if ($input['address'] === '') {
        $errors['address'] = 'Please enter your delivery address.';
    }

    if (empty($errors)) {
        try {
            $orderId = Order::create($input, $items, $total);
            Cart::clear();
            flash('success', 'Thank you for your order!');
            redirect(url('order-success.php?id=' . $orderId));
        } catch (Throwable $e) {
            $errors['_'] = 'Could not place your order: ' . $e->getMessage();
        }
    }
}

$pageTitle = 'Checkout - ' . SITE_NAME;
require __DIR__ . '/includes/header.php';
?>

<h2 class="mb-4">Checkout</h2>

<?php if (!empty($errors['_'])): ?>
    <div class="alert alert-danger"><?= e($errors['_']) ?></div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-md-7">
        <form method="post" novalidate>
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">Full name</label>
                <input name="name" class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                       value="<?= e($input['name']) ?>">
                <?php if (isset($errors['name'])): ?>
                    <div class="invalid-feedback"><?= e($errors['name']) ?></div>
                <?php endif; ?>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email</label>
                    <input name="email" type="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                           value="<?= e($input['email']) ?>">
                    <?php if (isset($errors['email'])): ?>
                        <div class="invalid-feedback"><?= e($errors['email']) ?></div>
                    <?php endif; ?>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Phone</label>
                    <input name="phone" class="form-control <?= isset($errors['phone']) ? 'is-invalid' : '' ?>"
                           value="<?= e($input['phone']) ?>">
                    <?php if (isset($errors['phone'])): ?>
                        <div class="invalid-feedback"><?= e($errors['phone']) ?></div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Delivery address</label>
                <textarea name="address" rows="3" class="form-control <?= isset($errors['address']) ? 'is-invalid' : '' ?>"><?= e($input['address']) ?></textarea>
                <?php if (isset($errors['address'])): ?>
                    <div class="invalid-feedback"><?= e($errors['address']) ?></div>
                <?php endif; ?>
            </div>
            <button class="btn btn-primary btn-lg">Place order (<?= format_money($total) ?>)</button>
        </form>
    </div>
    <div class="col-md-5">
        <div class="card">
            <div class="card-body">
                <h5>Order summary</h5>
                <ul class="list-unstyled mb-0">
                    <?php foreach ($items as $row): /** @var Product $p */ $p = $row['product']; ?>
                        <li class="d-flex justify-content-between border-bottom py-2">
                            <span><?= e($p->name) ?> &times; <?= (int) $row['quantity'] ?></span>
                            <span><?= format_money($row['line_total']) ?></span>
                        </li>
                    <?php endforeach; ?>
                    <li class="d-flex justify-content-between pt-2 fw-bold">
                        <span>Total</span>
                        <span><?= format_money($total) ?></span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
