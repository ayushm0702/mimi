<?php
require __DIR__ . '/../includes/init.php';
$admin = require_admin();
if (is_post()) {
    csrf_check();
    $id = (int) input($_POST, 'id');
    if ($id === (int) $admin['id']) {
        flash('You cannot change your own account here.', 'error');
    } elseif (input($_POST, 'action') === 'delete') {
        $db->run('DELETE FROM users WHERE id = ?', [$id]);
        flash('User deleted.');
    } else {
        $db->run('UPDATE users SET role = ? WHERE id = ?', [input($_POST, 'role') === 'admin' ? 'admin' : 'customer', $id]);
        flash('Role updated.');
    }
    redirect('admin/users.php');
}
$rows = $db->all('SELECT id, name, email, phone, role FROM users ORDER BY id');
$pageTitle = 'Manage users';
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/admin_nav.php';
?>
<div class="table-wrap"><table>
    <tr><th>Name</th><th>Email</th><th>Mobile</th><th>Role</th><th></th></tr>
    <?php foreach ($rows as $r): ?>
        <tr><td><?= e($r['name']) ?></td><td><?= e($r['email']) ?></td><td><?= e($r['phone']) ?></td><td><span class="badge"><?= e($r['role']) ?></span></td>
            <td><?php if ($r['id'] != $admin['id']): ?>
                <form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>">
                    <input type="hidden" name="role" value="<?= $r['role'] === 'admin' ? 'customer' : 'admin' ?>">
                    <button class="btn small">Make <?= $r['role'] === 'admin' ? 'customer' : 'admin' ?></button></form>
                <form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>"><input type="hidden" name="action" value="delete">
                    <button class="btn small danger" data-confirm="Delete this user and their bookings?">Delete</button></form>
            <?php endif; ?></td></tr>
    <?php endforeach; ?>
</table></div>
</div></section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
