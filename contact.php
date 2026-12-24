<?php
require __DIR__ . '/includes/init.php';
$errors = [];
if (is_post()) {
    csrf_check();
    $name = input($_POST, 'name');
    $email = input($_POST, 'email');
    $subject = input($_POST, 'subject');
    $message = input($_POST, 'message');
    if (strlen($name) < 2 || strlen($name) > 80) $errors[] = 'Enter your name.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120) $errors[] = 'Enter a valid email.';
    if (strlen($subject) < 3 || strlen($subject) > 120) $errors[] = 'Enter a subject.';
    if (strlen($message) < 10 || strlen($message) > 2000) $errors[] = 'Message must be 10 to 2000 characters.';
    if (!$errors) {
        $db->run('INSERT INTO enquiries (name, email, subject, message) VALUES (?, ?, ?, ?)', [$name, $email, $subject, $message]);
        flash('Thank you. Your message has been received.');
        redirect('contact.php');
    }
}
$pageTitle = 'Contact us';
require __DIR__ . '/includes/header.php';
?>
<section class="page-head"><div class="wrap"><h1>Contact us</h1></div></section>
<section class="section">
    <div class="wrap grid cols-2">
        <form class="card" method="post" data-validate style="border-top:6px solid #1E88E5">
            <?= csrf_field() ?>
            <?php errors_box($errors); ?>
            <label>Name <input name="name" minlength="2" maxlength="80" required value="<?= e(input($_POST, 'name')) ?>"></label>
            <label>Email <input type="email" name="email" maxlength="120" required value="<?= e(input($_POST, 'email')) ?>"></label>
            <label>Subject <input name="subject" minlength="3" maxlength="120" required value="<?= e(input($_POST, 'subject')) ?>"></label>
            <label>Message <textarea name="message" rows="5" minlength="10" maxlength="2000" required><?= e(input($_POST, 'message')) ?></textarea></label>
            <button class="btn">Send message</button>
        </form>
        <div>
            <iframe class="map" title="Head office map" loading="lazy" src="https://www.google.com/maps?q=CBD+Belapur,Navi+Mumbai&amp;output=embed"></iframe>
            <p style="margin-top:1rem;color:#0A2A66"><strong>Head office (sample):</strong> CBD Belapur, Navi Mumbai<br>support@bluehorizon.test</p>
        </div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
