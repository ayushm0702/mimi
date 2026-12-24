<?php
require __DIR__ . '/includes/init.php';
if ($currentUser) redirect('home.php');
$errors = [];
if (is_post()) {
    csrf_check();
    $name = input($_POST, 'name');
    $email = strtolower(input($_POST, 'email'));
    $phone = input($_POST, 'phone');
    $password = input($_POST, 'password');
    if (!preg_match("/^[\p{L} .'-]{2,80}$/u", $name)) $errors[] = 'Name may contain letters and spaces only.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120) $errors[] = 'Enter a valid email.';
    if (!preg_match('/^[6-9]\d{9}$/', $phone)) $errors[] = 'Enter a 10-digit mobile number.';
    if (!preg_match('/^(?=.*[A-Za-z])(?=.*\d).{8,72}$/', $password)) $errors[] = 'Password needs 8+ characters with a letter and a number.';
    if ($password !== input($_POST, 'confirm')) $errors[] = 'Passwords do not match.';
    if (!$errors && $users->findByEmail($email)) $errors[] = 'That email is already registered.';
    if (!$errors) {
        $users->startSession($users->register($name, $email, $phone, $password));
        flash('Welcome to BlueHorizon Lines!');
        redirect('home.php');
    }
}
$pageTitle = 'Register';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/auth_style.php';
?>
<section class="auth">
    <form class="card auth-card" method="post" data-validate>
        <img src="<?= url('assets/images/logo.png') ?>" alt="BlueHorizon Lines">
        <h1>Create account</h1>
        <?= csrf_field() ?>
        <?php errors_box($errors); ?>
        <label>Full name <input name="name" minlength="2" maxlength="80" autocomplete="name" required value="<?= e(input($_POST, 'name')) ?>"></label>
        <label>Email <input type="email" name="email" maxlength="120" autocomplete="email" required value="<?= e(input($_POST, 'email')) ?>"></label>
        <label>Mobile <input type="tel" name="phone" pattern="[6-9][0-9]{9}" title="10-digit mobile number" autocomplete="tel" required value="<?= e(input($_POST, 'phone')) ?>"></label>
        <label>Password <input type="password" name="password" minlength="8" maxlength="72" pattern="(?=.*[A-Za-z])(?=.*[0-9]).{8,}" title="8+ characters with a letter and a number" autocomplete="new-password" required></label>
        <label>Confirm password <input type="password" name="confirm" data-match="password" autocomplete="new-password" required></label>
        <button class="btn">Register</button>
        <p>Already registered? <a href="<?= url('login.php') ?>">Log in</a></p>
    </form>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
