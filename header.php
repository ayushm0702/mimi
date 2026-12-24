<?php
/* Set $pageTitle before including this file. */
$page = basename($_SERVER['SCRIPT_NAME']);
$inAdmin = str_contains($_SERVER['SCRIPT_NAME'], '/admin/');
$nav = [
    'services.php'  => 'Services',
    'quote.php'     => 'Get a Quote',
    'track.php'     => 'Track',
    'schedules.php' => 'Schedules',
    'ports.php'     => 'Ports & Offices',
    'about.php'     => 'About',
    'contact.php'   => 'Contact',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ?? 'Shipping Line Portal') ?> | BlueHorizon Lines</title>
    <link rel="icon" href="<?= url('assets/images/favicon.png') ?>">
    <link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">
</head>
<body data-base="<?= e(BASE) ?>">
<a class="skip" href="#main">Skip to content</a>
<header class="topbar">
    <div class="wrap nav-row">
        <a class="brand" href="<?= url($currentUser ? 'home.php' : 'index.php') ?>">
            <img src="<?= url('assets/images/logo-mark.png') ?>" alt="">
            <span>Blue<b>Horizon</b> <small>Lines</small></span>
        </a>
        <button class="menu-btn" type="button" aria-label="Menu" aria-expanded="false" aria-controls="menu">☰</button>
        <nav id="menu">
            <?php foreach ($nav as $file => $label): ?>
                <a href="<?= url($file) ?>" <?= !$inAdmin && $page === $file ? 'class="active"' : '' ?>><?= e($label) ?></a>
            <?php endforeach; ?>
            <?php if ($currentUser): ?>
                <a href="<?= url('dashboard.php') ?>">Dashboard</a>
                <?php if ($currentUser['role'] === 'admin'): ?><a href="<?= url('admin/index.php') ?>">Admin</a><?php endif; ?>
                <form method="post" action="<?= url('logout.php') ?>"><?= csrf_field() ?><button class="btn small">Logout</button></form>
            <?php else: ?>
                <a href="<?= url('login.php') ?>">Login</a>
                <a class="btn small" href="<?= url('register.php') ?>">Register</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main id="main">
<?php foreach ($_SESSION['flash'] ?? [] as [$type, $message]): ?>
    <div class="wrap"><div class="alert <?= e($type) ?>" role="status"><?= e($message) ?></div></div>
<?php endforeach; unset($_SESSION['flash']); ?>
