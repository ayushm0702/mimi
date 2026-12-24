<?php
require __DIR__ . '/includes/init.php';
$token = input($_GET, 'token');
$user = $token !== '' ? $users->findByResetToken($token) : null;
if (!$user) {
    flash('That reset link is invalid or has expired.', 'error');
    redirect('forgot-password.php');
}
$errors = [];
if (is_post()) {
    csrf_check();
    $password = input($_POST, 'password');
    if (!preg_match('/^(?=.*[A-Za-z])(?=.*\d).{8,72}$/', $password)) $errors[] = 'Password needs 8+ characters with a letter and a number.';
    if ($password !== input($_POST, 'confirm')) $errors[] = 'Passwords do not match.';
    if (!$errors) {
        $users->setPassword((int) $user['id'], $password);
        flash('Password changed. Please log in.');
        redirect('login.php');
    }
}
$pageTitle = 'Reset password';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/auth_style.php';
?>
<section class="auth">
    <form class="card auth-card" method="post" data-validate>
        <h1>New password</h1>
        <?= csrf_field() ?>
        <?php errors_box($errors); ?>
        <label>New password <input type="password" name="password" minlength="8" maxlength="72" required autocomplete="new-password"></label>
        <label>Confirm <input type="password" name="confirm" data-match="password" required autocomplete="new-password"></label>
        <button class="btn">Change password</button>
    </form>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
