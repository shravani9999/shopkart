<?php
$cartCount = Cart::totalItems();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ?? SITE_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= url('/') ?>">🛒 <?= e(SITE_NAME) ?></a>
        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <form class="d-flex ms-auto me-3" method="get" action="<?= url('/') ?>">
                <input class="form-control me-2" name="q" placeholder="Search products"
                       value="<?= e($_GET['q'] ?? '') ?>">
                <button class="btn btn-light">Search</button>
            </form>
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link position-relative" href="<?= url('cart.php') ?>">
                        Cart
                        <span class="badge bg-danger rounded-pill" id="cart-count"><?= $cartCount ?></span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= url('admin/') ?>">Admin</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
<main class="container py-4">
    <?php if ($msg = flash('success')): ?>
        <div class="alert alert-success"><?= e($msg) ?></div>
    <?php endif; ?>
    <?php if ($msg = flash('error')): ?>
        <div class="alert alert-danger"><?= e($msg) ?></div>
    <?php endif; ?>
