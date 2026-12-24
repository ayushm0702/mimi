<?php
require __DIR__ . '/includes/init.php';
$user = require_login();
$quote = $db->one(
    'SELECT q.*, o.name AS origin, d.name AS destination, c.name AS container
     FROM quotes q JOIN ports o ON o.id = q.origin_port_id JOIN ports d ON d.id = q.destination_port_id
     JOIN container_types c ON c.id = q.container_type_id
     LEFT JOIN bookings b ON b.quote_id = q.id
     WHERE q.id = ? AND b.id IS NULL AND (q.user_id IS NULL OR q.user_id = ?)',
    [$_SESSION['quote_id'] ?? 0, $user['id']]);
if (!$quote) {
    flash('Get a quote first, then book it.', 'error');
    redirect('quote.php');
}

$errors = [];
if (is_post()) {
    csrf_check();
    $cargo = input($_POST, 'cargo');
    $consignee = input($_POST, 'consignee');
    $address = input($_POST, 'address');
    $pickup = input($_POST, 'pickup');
    $date = DateTime::createFromFormat('Y-m-d', $pickup);
    if (strlen($cargo) < 3 || strlen($cargo) > 255) $errors[] = 'Describe the cargo (3 to 255 characters).';
    if (strlen($consignee) < 2 || strlen($consignee) > 80) $errors[] = 'Enter the consignee name.';
    if (strlen($address) < 8 || strlen($address) > 255) $errors[] = 'Enter a full delivery address.';
    if (!$date || $date->format('Y-m-d') !== $pickup || $pickup < date('Y-m-d')) $errors[] = 'Pick-up date must be today or later.';

    if (!$errors) {
        $db->run('UPDATE quotes SET user_id = ? WHERE id = ?', [$user['id'], $quote['id']]);
        $db->run('INSERT INTO bookings (user_id, quote_id, cargo_description, consignee_name, consignee_address, pickup_date)
                  VALUES (?, ?, ?, ?, ?, ?)', [$user['id'], $quote['id'], $cargo, $consignee, $address, $pickup]);
        $bookingId = $db->lastId();
        $trackingId = sprintf('BHL%s%06d', date('Y'), $bookingId);
        $db->run('UPDATE bookings SET tracking_id = ? WHERE id = ?', [$trackingId, $bookingId]);
        $db->run("INSERT INTO tracking_updates (booking_id, status, location, note) VALUES (?, 'Booked', ?, 'Booking received')",
            [$bookingId, $quote['origin']]);
        unset($_SESSION['quote_id']);
        flash("Booking confirmed. Your tracking ID is $trackingId. You can upload documents below.");
        redirect('booking.php?id=' . $bookingId);
    }
}
$pageTitle = 'Book shipment';
require __DIR__ . '/includes/header.php';
?>
<section class="page-head"><div class="wrap"><h1>Book your shipment</h1></div></section>
<section class="section">
    <div class="wrap grid cols-2">
        <aside class="card">
            <h2>Quote summary</h2>
            <p><strong><?= e($quote['origin']) ?> → <?= e($quote['destination']) ?></strong><br>
               <?= e($quote['quantity']) ?> × <?= e($quote['container']) ?><br>
               <?= number_format((float) $quote['weight_kg']) ?> kg</p>
            <h2><?= money($quote['total']) ?></h2>
        </aside>
        <form class="card" method="post" data-validate>
            <?= csrf_field() ?>
            <?php errors_box($errors); ?>
            <label>Cargo description <input name="cargo" minlength="3" maxlength="255" required value="<?= e(input($_POST, 'cargo')) ?>"></label>
            <label>Consignee name <input name="consignee" minlength="2" maxlength="80" required value="<?= e(input($_POST, 'consignee')) ?>"></label>
            <label>Delivery address <textarea name="address" rows="3" minlength="8" maxlength="255" required><?= e(input($_POST, 'address')) ?></textarea></label>
            <label>Pick-up date <input type="date" name="pickup" min="<?= date('Y-m-d') ?>" required value="<?= e(input($_POST, 'pickup')) ?>"></label>
            <button class="btn">Confirm booking</button>
        </form>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
