<?php
require __DIR__ . '/../includes/init.php';
require_admin();
$errors = [];
if (is_post()) {
    csrf_check();
    $values = [];
    foreach (['base_price', 'per_nm', 'per_tonne'] as $col) {
        $v = filter_var(input($_POST, $col), FILTER_VALIDATE_FLOAT);
        if ($v === false || $v < 0 || $v > 999999) $errors[] = 'Prices must be from 0 to 999999.';
        $values[] = $v;
    }
    if (!$errors) {
        $db->run('UPDATE rates SET base_price = ?, per_nm = ?, per_tonne = ? WHERE id = ?', [...$values, (int) input($_POST, 'id')]);
        flash('Rate updated.');
        redirect('admin/rates.php');
    }
}
$rows = $db->all('SELECT r.*, c.name FROM rates r JOIN container_types c ON c.id = r.container_type_id ORDER BY c.id');
$pageTitle = 'Containers and rates';
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/admin_nav.php';
errors_box($errors);
?>
<div class="grid cols-3">
<?php foreach ($rows as $r): ?>
    <form class="card" method="post">
        <h3><?= e($r['name']) ?></h3>
        <?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>">
        <label>Base price (₹) <input type="number" step="0.01" min="0" name="base_price" value="<?= e($r['base_price']) ?>" required></label>
        <label>Per nautical mile (₹) <input type="number" step="0.01" min="0" name="per_nm" value="<?= e($r['per_nm']) ?>" required></label>
        <label>Per tonne (₹) <input type="number" step="0.01" min="0" name="per_tonne" value="<?= e($r['per_tonne']) ?>" required></label>
        <button class="btn small">Save</button>
    </form>
<?php endforeach; ?>
</div>
</div></section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
