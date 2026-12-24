</main>
<footer class="footer">
    <div class="wrap grid cols-4">
        <div>
            <img class="footer-logo" src="<?= url('assets/images/logo.png') ?>" alt="BlueHorizon Lines logo">
            <p>Connecting ports, people and cargo across the horizon.</p>
        </div>
        <div>
            <h3>Company</h3>
            <a href="<?= url('about.php') ?>">About us</a>
            <a href="<?= url('ports.php') ?>">Ports &amp; offices</a>
            <a href="<?= url('contact.php') ?>">Contact</a>
        </div>
        <div>
            <h3>Services</h3>
            <a href="<?= url('services.php') ?>">All services</a>
            <a href="<?= url('services.php#containers') ?>">Container guide</a>
            <a href="<?= url('quote.php') ?>">Freight quote</a>
            <a href="<?= url('track.php') ?>">Track shipment</a>
        </div>
        <div>
            <h3>Reach us (sample)</h3>
            <p>CBD Belapur, Navi Mumbai<br>+91 00000 00000<br>support@bluehorizon.test</p>
        </div>
    </div>
    <p class="copy">© <?= date('Y') ?> BlueHorizon Lines. A college mini project; the company, prices and data are fictional.</p>
</footer>
<script src="<?= url('assets/js/main.js') ?>"></script>
<?php foreach ($scripts ?? [] as $script): ?>
<script src="<?= url('assets/js/' . $script) ?>"></script>
<?php endforeach; ?>
</body>
</html>
