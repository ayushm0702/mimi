<?php
/* Expects: $table, $fields [column => [label, type]], $pageTitle, $self.
   Column and table names come only from our own PHP files, never from the user. */
require_admin();
$errors = [];
$editId = (int) input($_GET, 'edit');
if (is_post()) {
    csrf_check();
    $id = (int) input($_POST, 'id');
    try {
        if (input($_POST, 'action') === 'delete') {
            $db->run("DELETE FROM $table WHERE id = ?", [$id]);
            flash('Record deleted.');
            redirect($self);
        }
        $values = [];
        foreach ($fields as $col => [$label, $type]) {
            $values[$col] = input($_POST, $col);
            if ($values[$col] === '') $errors[] = "$label is required.";
            elseif ($type === 'number' && !is_numeric($values[$col])) $errors[] = "$label must be a number.";
            elseif ($type === 'date' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $values[$col])) $errors[] = "$label must be a date.";
        }
        if (isset($validate)) $errors = array_merge($errors, $validate($values));
        if (!$errors) {
            $cols = array_keys($values);
            if ($id) {
                $set = implode(', ', array_map(fn($c) => "$c = ?", $cols));
                $db->run("UPDATE $table SET $set WHERE id = ?", [...array_values($values), $id]);
            } else {
                $marks = implode(', ', array_fill(0, count($cols), '?'));
                $db->run("INSERT INTO $table (" . implode(', ', $cols) . ") VALUES ($marks)", array_values($values));
            }
            flash('Saved.');
            redirect($self);
        }
    } catch (PDOException $ex) {
        error_log($ex->getMessage());
        $errors[] = 'The database rejected this change. The record may be in use, duplicated or too long.';
    }
}
$rows = $db->all("SELECT * FROM $table ORDER BY id DESC");
$edit = $editId ? $db->one("SELECT * FROM $table WHERE id = ?", [$editId]) : null;
$portNames = array_column(port_list(), 'name', 'id');
require __DIR__ . '/header.php';
require __DIR__ . '/admin_nav.php';
errors_box($errors);
?>
<form class="card grid cols-3" method="post" action="<?= url($self . ($edit ? '?edit=' . $edit['id'] : '')) ?>">
    <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) ($edit['id'] ?? 0) ?>">
    <?php foreach ($fields as $col => [$label, $type]): $val = input($_POST, $col) ?: ($edit[$col] ?? ''); ?>
        <label><?= e($label) ?>
            <?php if ($type === 'port'): ?><select name="<?= $col ?>" required><?= options(port_list(), $val) ?></select>
            <?php else: ?><input type="<?= $type ?>" name="<?= $col ?>" value="<?= e($val) ?>" <?= $type === 'number' ? 'step="any"' : '' ?> required><?php endif; ?>
        </label>
    <?php endforeach; ?>
    <div class="actions"><button class="btn"><?= $edit ? 'Update' : 'Add new' ?></button><?php if ($edit): ?><a href="<?= url($self) ?>">Cancel</a><?php endif; ?></div>
</form>
<div class="table-wrap" style="margin-top:1.3rem"><table>
    <tr><?php foreach ($fields as [$label]): ?><th><?= e($label) ?></th><?php endforeach; ?><th></th></tr>
    <?php foreach ($rows as $r): ?>
        <tr><?php foreach ($fields as $col => [, $type]): ?><td><?= e($type === 'port' ? ($portNames[$r[$col]] ?? '') : $r[$col]) ?></td><?php endforeach; ?>
            <td><a class="btn small" href="<?= url($self . '?edit=' . $r['id']) ?>">Edit</a>
                <form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>"><input type="hidden" name="action" value="delete">
                    <button class="btn small danger" data-confirm="Delete this record?">Delete</button></form></td></tr>
    <?php endforeach; ?>
</table></div>
</div></section>
<?php require __DIR__ . '/footer.php'; ?>
