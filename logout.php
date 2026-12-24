<?php
require __DIR__ . '/includes/init.php';
if (is_post()) {
    csrf_check();
    if ($currentUser) $users->forget((int) $currentUser['id']);
    $_SESSION = [];
    session_regenerate_id(true);
    flash('You have been logged out.');
}
redirect('index.php');
