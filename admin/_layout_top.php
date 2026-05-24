<?php
/**
 * Admin chrome (top half). Included by every admin page after init.php.
 * Pages that require auth must call User::isLoggedIn() check themselves,
 * usually via the helper in this file.
 */
function require_admin(): void
{
    if (!User::isLoggedIn()) {
        flash('error', 'Please log in to continue.');
        redirect(url('admin/index.php'));
    }
}

$activePage = $activePage ?? '';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ?? 'Admin - ' . SITE_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <span class="navbar-brand">🛒 <?= e(SITE_NAME) ?> Admin</span>
        <div class="text-light small">
            <?php if (User::isLoggedIn()): ?>
                Signed in as <strong><?= e($_SESSION['admin_username']) ?></strong>
                &middot; <a href="<?= url('admin/logout.php') ?>" class="text-light">Logout</a>
                &middot; <a href="<?= url('/') ?>" class="text-light">View store</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
<div class="container-fluid">
    <div class="row">
        <?php if (User::isLoggedIn()): ?>
        <aside class="col-md-2 admin-sidebar">
            <a href="<?= url('admin/dashboard.php') ?>" class="<?= $activePage === 'dashboard' ? 'active' : '' ?>">Dashboard</a>
            <a href="<?= url('admin/products.php') ?>"  class="<?= $activePage === 'products'  ? 'active' : '' ?>">Products</a>
            <a href="<?= url('admin/orders.php') ?>"    class="<?= $activePage === 'orders'    ? 'active' : '' ?>">Orders</a>
        </aside>
        <main class="col-md-10 py-4 px-4">
        <?php else: ?>
        <main class="col-md-12 py-5 px-4">
        <?php endif; ?>
            <?php if ($msg = flash('success')): ?>
                <div class="alert alert-success"><?= e($msg) ?></div>
            <?php endif; ?>
            <?php if ($msg = flash('error')): ?>
                <div class="alert alert-danger"><?= e($msg) ?></div>
            <?php endif; ?>
