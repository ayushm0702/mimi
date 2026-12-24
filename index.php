<?php
require __DIR__ . '/../includes/init.php';
require_admin();
$counts = [];
foreach (['users' => 'Users', 'bookings' => 'Bookings', 'ports' => 'Ports', 'vessel_schedules' => 'Sailings', 'enquiries' => 'Enquiries'] as $table => $label) {
    $counts[$label] = $db->one("SELECT COUNT(*) AS n FROM $table")['n'];   // table names are fixed above
}
$pageTitle = 'Admin panel';
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/admin_nav.php';
?>
<div class="grid cols-3">
    <?php foreach ($counts as $label => $n): ?><div class="card center"><h2><?= (int) $n ?></h2><p><?= e($label) ?></p></div><?php endforeach; ?>
</div>
</div></section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
