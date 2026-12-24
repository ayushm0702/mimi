<?php
require __DIR__ . '/includes/init.php';
$origin = input($_GET, 'origin');
$destination = input($_GET, 'destination');
$from = input($_GET, 'date') ?: date('Y-m-d');
$sql = 'SELECT s.*, o.name AS origin, d.name AS destination FROM vessel_schedules s
        JOIN ports o ON o.id = s.origin_port_id JOIN ports d ON d.id = s.destination_port_id
        WHERE s.departure_date >= ?';
$params = [preg_match('/^\d{4}-\d{2}-\d{2}$/', $from) ? $from : date('Y-m-d')];
if ($origin !== '') { $sql .= ' AND s.origin_port_id = ?'; $params[] = (int) $origin; }
if ($destination !== '') { $sql .= ' AND s.destination_port_id = ?'; $params[] = (int) $destination; }
$rows = $db->all($sql . ' ORDER BY s.departure_date', $params);
$ports = port_list();
$pageTitle = 'Vessel schedules';
require __DIR__ . '/includes/header.php';
?>
<section class="page-head"><div class="wrap"><h1>Vessel schedules</h1></div></section>
<section class="section">
    <div class="wrap">
        <form class="card grid cols-4" method="get">
            <label>Origin <select name="origin"><?= options($ports, $origin) ?></select></label>
            <label>Destination <select name="destination"><?= options($ports, $destination) ?></select></label>
            <label>Departing from <input type="date" name="date" value="<?= e($params[0]) ?>"></label>
            <div><button class="btn" style="margin-top:1.6rem">Search</button></div>
        </form>
        <div class="table-wrap" style="margin-top:1.3rem"><table>
            <tr><th>Vessel</th><th>Voyage</th><th>From</th><th>To</th><th>Departs</th><th>Arrives</th></tr>
            <?php foreach ($rows as $r): ?>
                <tr><td><?= e($r['vessel_name']) ?></td><td><?= e($r['voyage_no']) ?></td><td><?= e($r['origin']) ?></td><td><?= e($r['destination']) ?></td>
                    <td><?= e(date('d M Y', strtotime($r['departure_date']))) ?></td><td><?= e(date('d M Y', strtotime($r['arrival_date']))) ?></td></tr>
            <?php endforeach; ?>
            <?php if (!$rows): ?><tr><td colspan="6">No sailings match your search.</td></tr><?php endif; ?>
        </table></div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
