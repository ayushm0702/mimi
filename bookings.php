<?php
require __DIR__ . '/../includes/init.php';
require_admin();
$statuses = [...STATUSES, 'Cancelled'];
if (is_post()) {
    csrf_check();
    $id = (int) input($_POST, 'id');
    $status = input($_POST, 'status');
    if (input($_POST, 'action') === 'delete') {
        $db->run('DELETE FROM bookings WHERE id = ?', [$id]);
        flash('Booking deleted.');
    } elseif (in_array($status, $statuses, true) && $db->one('SELECT id FROM bookings WHERE id = ?', [$id])) {
        $db->run('UPDATE bookings SET status = ? WHERE id = ?', [$status, $id]);
        $db->run('INSERT INTO tracking_updates (booking_id, status, location, note) VALUES (?, ?, ?, ?)',
            [$id, $status, substr(input($_POST, 'location'), 0, 100), substr(input($_POST, 'note'), 0, 255)]);
        flash('Tracking updated.');
    }
    redirect('admin/bookings.php');
}
$rows = $db->all('SELECT b.id, b.tracking_id, b.status, u.name FROM bookings b JOIN users u ON u.id = b.user_id ORDER BY b.id DESC');
$pageTitle = 'Bookings and tracking';
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/admin_nav.php';
?>
<div class="grid cols-2">
<?php foreach ($rows as $r): ?>
    <article class="card">
        <h3><a href="<?= url('booking.php?id=' . $r['id']) ?>"><?= e($r['tracking_id']) ?></a></h3>
        <p><?= e($r['name']) ?> · <span class="badge"><?= e($r['status']) ?></span></p>
        <form method="post">
            <?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>">
            <label>Status <select name="status"><?php foreach ($statuses as $s): ?><option <?= $s === $r['status'] ? 'selected' : '' ?>><?= e($s) ?></option><?php endforeach; ?></select></label>
            <label>Location <input name="location" maxlength="100"></label>
            <label>Note <input name="note" maxlength="255"></label>
            <button class="btn small">Add update</button>
            <button class="btn small danger" name="action" value="delete" data-confirm="Delete this booking?">Delete</button>
        </form>
    </article>
<?php endforeach; ?>
</div>
<?php if (!$rows): ?><p>No bookings yet.</p><?php endif; ?>
</div></section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
