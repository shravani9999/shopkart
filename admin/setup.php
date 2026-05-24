<?php
/**
 * One-time setup script. Creates the first admin user with a hashed password.
 * Delete (or rename) this file after running it once.
 */
require_once __DIR__ . '/../includes/init.php';

$done    = false;
$error   = null;
$message = null;

$stmt           = Database::connection()->query('SELECT COUNT(*) FROM admin_users');
$adminCount     = (int) $stmt->fetchColumn();
$alreadyExists  = $adminCount > 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$alreadyExists) {
    $username        = trim((string) ($_POST['username'] ?? ''));
    $password        = (string) ($_POST['password'] ?? '');
    $passwordConfirm = (string) ($_POST['password_confirm'] ?? '');

    if ($username === '' || strlen($username) < 3) {
        $error = 'Username must be at least 3 characters.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $passwordConfirm) {
        $error = 'Passwords do not match.';
    } elseif (User::exists($username)) {
        $error = 'That username is taken.';
    } else {
        User::register($username, $password);
        $done    = true;
        $message = 'Admin user created. You can now log in.';
    }
}
?>
<!doctype html>
<html><head>
    <meta charset="utf-8">
    <title>ShopKart - First-time setup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5" style="max-width: 480px">
    <div class="card">
        <div class="card-body p-4">
            <h4>ShopKart admin setup</h4>

            <?php if ($alreadyExists): ?>
                <div class="alert alert-warning mt-3">
                    An admin user already exists. For security, delete this file
                    (<code>admin/setup.php</code>) before going live.
                </div>
                <a href="<?= url('admin/index.php') ?>" class="btn btn-primary">Go to login</a>
            <?php elseif ($done): ?>
                <div class="alert alert-success mt-3"><?= e($message) ?></div>
                <p>Delete <code>admin/setup.php</code> now.</p>
                <a href="<?= url('admin/index.php') ?>" class="btn btn-primary">Go to login</a>
            <?php else: ?>
                <p class="text-muted">Create the first administrator account.</p>
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= e($error) ?></div>
                <?php endif; ?>
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input name="username" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input name="password" type="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Confirm password</label>
                        <input name="password_confirm" type="password" class="form-control" required>
                    </div>
                    <button class="btn btn-primary w-100">Create admin</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>
</body></html>
