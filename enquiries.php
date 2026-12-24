<?php
require __DIR__ . '/../includes/init.php';
require_admin();
if (is_post()) {
    csrf_check();
    $id = (int) input($_POST, 'id');
    if (input($_POST, 'action') === 'delete') $db->run('DELETE FROM enquiries WHERE id = ?', [$id]);
    else $db->run('UPDATE enquiries SET is_read = 1 WHERE id = ?', [$id]);
    redirect('admin/enquiries.php');
}
$rows = $db->all('SELECT * FROM enquiries ORDER BY id DESC');
$pageTitle = 'Enquiries';
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/admin_nav.php';
?>
<?php foreach ($rows as $r): ?>
    <article class="card" style="margin-bottom:1rem">
        <h3><?= e($r['subject']) ?> <?php if (!$r['is_read']): ?><span class="badge">New</span><?php endif; ?></h3>
        <p class="muted"><?= e($r['name']) ?> (<?= e($r['email']) ?>) · <?= e($r['created_at']) ?></p>
        <p><?= nl2br(e($r['message'])) ?></p>
        <form method="post" class="actions"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>">
            <button class="btn small" name="action" value="read">Mark as read</button>
            <button class="btn small danger" name="action" value="delete" data-confirm="Delete this enquiry?">Delete</button></form>
    </article>
<?php endforeach; ?>
<?php if (!$rows): ?><p>No enquiries yet.</p><?php endif; ?>
</div></section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
