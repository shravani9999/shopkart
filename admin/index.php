<?php
require_once __DIR__ . '/../includes/init.php';
require_once __DIR__ . '/_layout_top.php';

if (User::isLoggedIn()) {
    redirect(url('admin/dashboard.php'));
}

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = 'Please enter your username and password.';
    } elseif (User::attemptLogin($username, $password)) {
        flash('success', 'Welcome back, ' . $username . '!');
        redirect(url('admin/dashboard.php'));
    } else {
        $error = 'Invalid credentials.';
    }
}

$pageTitle = 'Admin login - ' . SITE_NAME;
?>

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card mt-5">
            <div class="card-body p-4">
                <h4 class="mb-3">Admin login</h4>
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= e($error) ?></div>
                <?php endif; ?>
                <form method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input name="username" class="form-control" autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input name="password" type="password" class="form-control">
                    </div>
                    <button class="btn btn-primary w-100">Sign in</button>
                </form>
                <p class="small text-muted mt-3 mb-0">
                    First-time setup: visit <code><?= url('admin/setup.php') ?></code> to create the admin account.
                </p>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/_layout_bottom.php'; ?>
