<?php
require __DIR__ . '/includes/init.php';
$ports = $db->all('SELECT * FROM ports ORDER BY country, name');
$offices = [
    ['Navi Mumbai (Head Office)', 'CBD Belapur, Navi Mumbai', 19.0180, 73.0390],
    ['Chennai', 'Rajaji Salai, Chennai', 13.0900, 80.2900],
    ['Kochi', 'Willingdon Island, Kochi', 9.9600, 76.2700],
    ['Dubai', 'Jebel Ali, Dubai', 25.0100, 55.0600],
    ['Singapore', 'Tanjong Pagar, Singapore', 1.2760, 103.8450],
];
$pageTitle = 'Ports and offices';
$scripts = ['offices.js'];
require __DIR__ . '/includes/header.php';
?>
<section class="page-head"><div class="wrap"><h1>Ports &amp; offices</h1><p>Office addresses are sample data.</p></div></section>
<section class="section">
    <div class="wrap">
        <div class="actions"><button class="btn" id="nearest-btn">Find my nearest office</button><span id="geo-status" role="status"></span></div>
        <iframe id="office-map" class="map" style="margin-top:1rem" title="Office map" loading="lazy"
                src="https://www.google.com/maps?q=19.018,73.039&amp;z=11&amp;output=embed"></iframe>
        <div class="grid cols-3" style="margin-top:1.3rem">
            <?php foreach ($offices as [$name, $address, $lat, $lng]): ?>
                <article class="card" data-lat="<?= $lat ?>" data-lng="<?= $lng ?>">
                    <h3><?= e($name) ?></h3><p><?= e($address) ?></p><button class="btn small">Show on map</button>
                </article>
            <?php endforeach; ?>
        </div>
        <h2 style="margin-top:2.5rem">Ports we serve</h2>
        <div class="table-wrap"><table>
            <tr><th>Code</th><th>Port</th><th>Country</th></tr>
            <?php foreach ($ports as $p): ?><tr><td><?= e($p['code']) ?></td><td><?= e($p['name']) ?></td><td><?= e($p['country']) ?></td></tr><?php endforeach; ?>
        </table></div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
