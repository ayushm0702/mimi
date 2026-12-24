<?php
require __DIR__ . '/includes/init.php';
if ($currentUser) redirect('home.php');
$errors = [];
if (is_post()) {
    csrf_check();
    // Simple brute-force slow-down: 5 wrong tries locks this session for 5 minutes.
    if (($_SESSION['locked_until'] ?? 0) > time()) {
        $errors[] = 'Too many attempts. Try again in a few minutes.';
    } elseif ($user = $users->login(strtolower(input($_POST, 'email')), input($_POST, 'password'))) {
        unset($_SESSION['fails'], $_SESSION['locked_until']);
        $users->startSession((int) $user['id']);
        if (!empty($_POST['remember'])) $users->remember((int) $user['id']);
        $to = $_SESSION['return_to'] ?? '';
        unset($_SESSION['return_to']);
        // Only allow returning to a page inside this site.
        redirect(preg_match('#^[a-z-]+(/[a-z-]+)?\.php(\?[\w=&%-]*)?$#', $to) ? $to : 'home.php');
    } else {
        $errors[] = 'Wrong email or password.';
        if (($_SESSION['fails'] = ($_SESSION['fails'] ?? 0) + 1) >= 5) {
            $_SESSION['locked_until'] = time() + 300;
            $_SESSION['fails'] = 0;
        }
    }
}
$pageTitle = 'Login';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/auth_style.php';
?>
<section class="auth">
    <form class="card auth-card" method="post" data-validate>
        <img src="<?= url('assets/images/logo.png') ?>" alt="BlueHorizon Lines">
        <h1>Log in</h1>
        <?= csrf_field() ?>
        <?php errors_box($errors); ?>
        <label>Email <input type="email" name="email" autocomplete="email" required value="<?= e(input($_POST, 'email')) ?>"></label>
        <label>Password <input type="password" name="password" autocomplete="current-password" required></label>
        <label class="check"><input type="checkbox" name="remember" value="1">Remember me for 30 days</label>
        <button class="btn">Log in</button>
        <p><a href="<?= url('forgot-password.php') ?>">Forgot password?</a> · <a href="<?= url('register.php') ?>">Create account</a></p>
    </form>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
