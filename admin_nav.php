<section class="page-head"><div class="wrap"><h1><?= e($pageTitle) ?></h1></div></section>
<section class="section"><div class="wrap">
<nav class="subnav" aria-label="Admin">
<?php foreach (['index' => 'Overview', 'users' => 'Users', 'bookings' => 'Bookings & tracking', 'ports' => 'Ports',
                'rates' => 'Containers & rates', 'schedules' => 'Schedules', 'enquiries' => 'Enquiries'] as $f => $label): ?>
    <a href="<?= url("admin/$f.php") ?>" class="<?= basename($_SERVER['SCRIPT_NAME']) === "$f.php" ? 'active' : '' ?>"><?= e($label) ?></a>
<?php endforeach; ?>
</nav>
