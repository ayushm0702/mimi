<?php
/* One booking: invoice, documents and cancel. */
require __DIR__ . '/includes/init.php';
$user = require_login();
$id = (int) input($_GET, 'id');
$booking = $db->one(
    'SELECT b.*, q.quantity, q.weight_kg, q.addons, q.total, o.name AS origin, d.name AS destination,
            c.name AS container, u.name AS customer, u.email
     FROM bookings b JOIN quotes q ON q.id = b.quote_id JOIN users u ON u.id = b.user_id
     JOIN ports o ON o.id = q.origin_port_id JOIN ports d ON d.id = q.destination_port_id
     JOIN container_types c ON c.id = q.container_type_id WHERE b.id = ?', [$id]);
if (!$booking || ($booking['user_id'] != $user['id'] && $user['role'] !== 'admin')) {
    http_response_code(404);
    exit('Booking not found.');
}

$errors = [];
if (is_post()) {
    csrf_check();
    if (input($_POST, 'action') === 'cancel' && $booking['status'] === 'Booked') {
        $db->run("UPDATE bookings SET status = 'Cancelled' WHERE id = ?", [$id]);
        $db->run("INSERT INTO tracking_updates (booking_id, status, note) VALUES (?, 'Cancelled', 'Cancelled by user')", [$id]);
        flash('Booking cancelled.');
        redirect('booking.php?id=' . $id);
    }
    if (input($_POST, 'action') === 'upload') {
        $file = $_FILES['document'] ?? null;
        $allowed = ['application/pdf' => 'pdf', 'image/jpeg' => 'jpg'];
        if (!$file || !is_int($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Choose a file (maximum 2 MB).';
        } elseif ($file['size'] > 2 * 1024 * 1024) {
            $errors[] = 'File must be 2 MB or smaller.';
        } else {
            // Check the real content type, never the name sent by the browser.
            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only PDF and JPG files are allowed.';
            } else {
                $stored = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
                if (move_uploaded_file($file['tmp_name'], ROOT . '/uploads/' . $stored)) {
                    $db->run('INSERT INTO documents (booking_id, original_name, stored_name) VALUES (?, ?, ?)',
                        [$id, substr(basename($file['name']), -150), $stored]);
                    flash('Document uploaded.');
                    redirect('booking.php?id=' . $id);
                }
                $errors[] = 'Could not save the file. Check that the uploads folder is writable.';
            }
        }
    }
}
$documents = $db->all('SELECT * FROM documents WHERE booking_id = ? ORDER BY id', [$id]);
$addons = array_filter(explode(',', $booking['addons']));
$pageTitle = 'Invoice ' . $booking['tracking_id'];
require __DIR__ . '/includes/header.php';
?>
<section class="section">
    <div class="wrap narrow">
        <?php errors_box($errors); ?>
        <article class="card">
            <img src="<?= url('assets/images/logo-mark.png') ?>" alt="BlueHorizon Lines" style="width:120px">
            <h1 style="font-size:1.6rem">Invoice <?= e($booking['tracking_id']) ?></h1>
            <p><span class="badge"><?= e($booking['status']) ?></span> Booked on <?= e(date('d M Y', strtotime($booking['created_at']))) ?></p>
            <table>
                <tr><td>Customer</td><td><?= e($booking['customer']) ?> (<?= e($booking['email']) ?>)</td></tr>
                <tr><td>Route</td><td><?= e($booking['origin']) ?> → <?= e($booking['destination']) ?></td></tr>
                <tr><td>Equipment</td><td><?= e($booking['quantity']) ?> × <?= e($booking['container']) ?>, <?= number_format((float) $booking['weight_kg']) ?> kg</td></tr>
                <tr><td>Cargo</td><td><?= e($booking['cargo_description']) ?></td></tr>
                <tr><td>Consignee</td><td><?= e($booking['consignee_name']) ?><br><?= e($booking['consignee_address']) ?></td></tr>
                <tr><td>Pick-up date</td><td><?= e(date('d M Y', strtotime($booking['pickup_date']))) ?></td></tr>
                <tr><td>Add-ons</td><td><?= $addons ? e(implode(', ', array_map(fn($k) => ADDONS[$k]['label'] ?? $k, $addons))) : 'None' ?></td></tr>
                <tr class="total"><td>Total (incl. GST)</td><td><?= money($booking['total']) ?></td></tr>
            </table>
            <div class="actions no-print" style="margin-top:1rem">
                <button class="btn small" onclick="window.print()">Print</button>
                <a class="btn small" href="<?= url('track.php?id=' . urlencode($booking['tracking_id'])) ?>">Track</a>
                <?php if ($booking['status'] === 'Booked'): ?>
                    <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="cancel">
                        <button class="btn small danger" data-confirm="Cancel this booking?">Cancel booking</button></form>
                <?php endif; ?>
            </div>
        </article>
        <article class="card no-print" style="margin-top:1.3rem">
            <h2>Documents</h2>
            <ul style="padding-left:1.2rem">
                <?php foreach ($documents as $doc): ?>
                    <li><a href="<?= url('download.php?id=' . $doc['id']) ?>"><?= e($doc['original_name']) ?></a></li>
                <?php endforeach; ?>
            </ul>
            <?php if (!$documents): ?><p class="muted">No documents uploaded.</p><?php endif; ?>
            <form method="post" enctype="multipart/form-data" data-validate>
                <?= csrf_field() ?><input type="hidden" name="action" value="upload">
                <label>Add a PDF or JPG (max 2 MB) <input type="file" name="document" accept=".pdf,.jpg,.jpeg" required></label>
                <button class="btn small">Upload</button>
            </form>
        </article>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
