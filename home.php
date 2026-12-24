<?php
require __DIR__ . '/includes/init.php';
$user = require_login();
$bookings = $db->all(
    'SELECT b.tracking_id, b.status, o.name AS origin, d.name AS destination
     FROM bookings b JOIN quotes q ON q.id = b.quote_id
     JOIN ports o ON o.id = q.origin_port_id JOIN ports d ON d.id = q.destination_port_id
     WHERE b.user_id = ? ORDER BY b.id DESC LIMIT 3', [$user['id']]);
$pageTitle = 'Home';
require __DIR__ . '/includes/header.php';
?>
<section class="page-head"><div class="wrap"><h1>Welcome, <?= e($user['name']) ?></h1><p>What would you like to do today?</p></div></section>
<section class="section">
    <div class="wrap">
        <div class="grid cols-3">
            <a class="card hover" href="<?= url('quote.php') ?>"><?= icon('box') ?><h3>Get a quote</h3><p>Instant freight estimate.</p></a>
            <a class="card hover" href="<?= url('track.php') ?>"><?= icon('ship') ?><h3>Track shipment</h3><p>See where your cargo is.</p></a>
            <a class="card hover" href="<?= url('dashboard.php') ?>"><?= icon('doc') ?><h3>My dashboard</h3><p>Bookings, invoices and profile.</p></a>
        </div>
        <h2 style="margin-top:2.5rem">Recent bookings</h2>
        <?php if (!$bookings): ?>
            <p>No bookings yet. <a href="<?= url('quote.php') ?>">Get your first quote.</a></p>
        <?php else: ?>
            <div class="table-wrap"><table>
                <tr><th>Tracking ID</th><th>Route</th><th>Status</th></tr>
                <?php foreach ($bookings as $b): ?>
                    <tr>
                        <td><a href="<?= url('track.php?id=' . urlencode($b['tracking_id'])) ?>"><?= e($b['tracking_id']) ?></a></td>
                        <td><?= e($b['origin']) ?> → <?= e($b['destination']) ?></td>
                        <td><span class="badge"><?= e($b['status']) ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </table></div>
        <?php endif; ?>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
