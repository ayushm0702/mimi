<?php
require __DIR__ . '/includes/init.php';
$user = require_login();
$errors = [];
if (is_post()) {
    csrf_check();
    $name = input($_POST, 'name');
    $phone = input($_POST, 'phone');
    $new = input($_POST, 'new_password');
    if (!preg_match("/^[\p{L} .'-]{2,80}$/u", $name)) $errors[] = 'Name may contain letters and spaces only.';
    if (!preg_match('/^[6-9]\d{9}$/', $phone)) $errors[] = 'Enter a 10-digit mobile number.';
    if ($new !== '') {
        if (!password_verify(input($_POST, 'current_password'), $user['password_hash'])) $errors[] = 'Current password is wrong.';
        if (!preg_match('/^(?=.*[A-Za-z])(?=.*\d).{8,72}$/', $new)) $errors[] = 'New password needs 8+ characters with a letter and a number.';
    }
    if (!$errors) {
        $db->run('UPDATE users SET name = ?, phone = ? WHERE id = ?', [$name, $phone, $user['id']]);
        if ($new !== '') $users->setPassword((int) $user['id'], $new);
        flash('Profile updated.');
        redirect('dashboard.php');
    }
}
$bookings = $db->all(
    'SELECT b.id, b.tracking_id, b.status, b.pickup_date, q.total, o.name AS origin, d.name AS destination
     FROM bookings b JOIN quotes q ON q.id = b.quote_id
     JOIN ports o ON o.id = q.origin_port_id JOIN ports d ON d.id = q.destination_port_id
     WHERE b.user_id = ? ORDER BY b.id DESC', [$user['id']]);
$pageTitle = 'Dashboard';
require __DIR__ . '/includes/header.php';
?>
<section class="page-head"><div class="wrap"><h1>My dashboard</h1></div></section>
<section class="section">
    <div class="wrap">
        <h2>My bookings</h2>
        <div class="table-wrap"><table>
            <tr><th>Tracking ID</th><th>Route</th><th>Pick-up</th><th>Total</th><th>Status</th><th></th></tr>
            <?php foreach ($bookings as $b): ?>
                <tr><td><?= e($b['tracking_id']) ?></td><td><?= e($b['origin']) ?> → <?= e($b['destination']) ?></td>
                    <td><?= e(date('d M Y', strtotime($b['pickup_date']))) ?></td><td><?= money($b['total']) ?></td>
                    <td><span class="badge"><?= e($b['status']) ?></span></td>
                    <td><a href="<?= url('booking.php?id=' . $b['id']) ?>">Invoice &amp; documents</a></td></tr>
            <?php endforeach; ?>
            <?php if (!$bookings): ?><tr><td colspan="6">No bookings yet.</td></tr><?php endif; ?>
        </table></div>
        <form class="card narrow" method="post" data-validate style="margin-top:2rem">
            <h2>My profile</h2>
            <?= csrf_field() ?>
            <?php errors_box($errors); ?>
            <p class="muted">Email: <?= e($user['email']) ?></p>
            <label>Name <input name="name" minlength="2" maxlength="80" required value="<?= e($user['name']) ?>"></label>
            <label>Mobile <input type="tel" name="phone" pattern="[6-9][0-9]{9}" title="10-digit mobile number" required value="<?= e($user['phone']) ?>"></label>
            <label>Current password (only to change it) <input type="password" name="current_password" autocomplete="current-password"></label>
            <label>New password <input type="password" name="new_password" minlength="8" maxlength="72" autocomplete="new-password"></label>
            <button class="btn">Save changes</button>
        </form>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
