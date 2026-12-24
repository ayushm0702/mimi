<?php
require __DIR__ . '/includes/init.php';
$types = $db->all('SELECT * FROM container_types ORDER BY id');
$pageTitle = 'Services';
require __DIR__ . '/includes/header.php';
?>
<section class="page-head"><div class="wrap"><h1>Our services</h1><p>From a single pallet to project cargo.</p></div></section>
<section class="section">
    <div class="wrap grid cols-3">
        <?php foreach (services() as [$ic, $title, $text]): ?>
            <article class="card hover"><?= icon($ic) ?><h3><?= e($title) ?></h3><p><?= e($text) ?></p></article>
        <?php endforeach; ?>
    </div>
</section>
<section class="section tint" id="containers">
    <div class="wrap">
        <h2>Container guide</h2>
        <p class="muted">Approximate internal sizes. Actual limits vary by container.</p>
        <div class="table-wrap"><table>
            <tr><th>Type</th><th>Internal size (L x W x H)</th><th>Capacity</th><th>Max load</th><th>Best for</th></tr>
            <?php foreach ($types as $t): ?>
                <tr><td><strong><?= e($t['name']) ?></strong></td><td><?= e($t['dimensions']) ?></td><td><?= e($t['capacity']) ?></td>
                    <td><?= number_format($t['max_payload_kg']) ?> kg</td><td><?= e($t['best_for']) ?></td></tr>
            <?php endforeach; ?>
        </table></div>
        <p style="margin-top:1.2rem"><a class="btn" href="<?= url('quote.php') ?>">Get a quote</a></p>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
