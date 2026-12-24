<?php
require __DIR__ . '/includes/init.php';
$sent = false;
$demoLink = '';
if (is_post()) {
    csrf_check();
    $user = $users->findByEmail(strtolower(input($_POST, 'email')));
    if ($user) {
        $token = $users->createResetToken((int) $user['id']);
        // XAMPP has no mail server, so on your own computer the link is shown on screen.
        // It is never shown to visitors of a hosted site.
        $local = in_array($_SERVER['REMOTE_ADDR'], ['127.0.0.1', '::1'], true)
              && preg_match('/^(localhost|127\.0\.0\.1)(:\d+)?$/', $_SERVER['HTTP_HOST'] ?? '');
        if ($local) {
            $demoLink = url('reset-password.php?token=' . $token);
        } else {
            $host = preg_replace('/[^A-Za-z0-9.:-]/', '', $_SERVER['SERVER_NAME']);
            $scheme = empty($_SERVER['HTTPS']) ? 'http' : 'https';
            @mail($user['email'], 'Reset your BlueHorizon password',
                "Open this link within 30 minutes:\n$scheme://$host" . url('reset-password.php?token=' . $token));
        }
    }
    $sent = true;
}
$pageTitle = 'Forgot password';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/auth_style.php';
?>
<section class="auth">
    <form class="card auth-card" method="post" data-validate>
        <h1>Forgot password</h1>
        <?= csrf_field() ?>
        <?php if ($sent): ?><div class="alert success">If that email is registered, a reset link has been created.</div><?php endif; ?>
        <?php if ($demoLink): ?><p><strong>Localhost demo:</strong> <a href="<?= e($demoLink) ?>">Reset your password</a></p><?php endif; ?>
        <label>Email <input type="email" name="email" required></label>
        <button class="btn">Send reset link</button>
        <p><a href="<?= url('login.php') ?>">Back to login</a></p>
    </form>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
