<?php
require __DIR__ . '/includes/init.php';
$pageTitle = 'About us';
require __DIR__ . '/includes/header.php';
?>
<style>
/* Internal CSS (syllabus requirement): styles used only on this page */
.values .card { border-top: 5px solid var(--bright); }
.journey { border-left: 4px solid var(--sky); padding-left: 1.2rem; }
</style>
<section class="page-head"><div class="wrap"><h1>About BlueHorizon Lines</h1><p>A shipping line portal built around the customer.</p></div></section>
<section class="section">
    <div class="wrap grid cols-2">
        <article>
            <h2>Who we are</h2>
            <p>BlueHorizon Lines is a fictional shipping line created for a Web Programming mini project. The portal lets customers get freight quotes, book cargo and follow each consignment online.</p>
            <h2>Our mission</h2>
            <p>To make international shipping clear, with visible pricing and status at every stage.</p>
        </article>
        <aside class="journey">
            <h3>How a shipment works</h3>
            <ol style="padding-left:1.2rem">
                <li>Get an instant quote.</li><li>Book and receive a tracking ID.</li><li>Upload documents.</li>
                <li>We pick up and load your cargo.</li><li>Track it until delivery.</li>
            </ol>
        </aside>
    </div>
</section>
<section class="section tint values">
    <div class="wrap grid cols-3">
        <article class="card"><h3>Reliability</h3><p>Planned sailings and regular status updates.</p></article>
        <article class="card"><h3>Transparency</h3><p>A cost breakdown with every quote.</p></article>
        <article class="card"><h3>Care</h3><p>Suitable equipment for each kind of cargo.</p></article>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
