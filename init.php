<?php
/* Loaded first by every page: config, classes, session and logged-in user. */
require __DIR__ . '/../config/config.php';
require __DIR__ . '/../classes/Database.php';
require __DIR__ . '/../classes/User.php';
require __DIR__ . '/../classes/Quote.php';
require __DIR__ . '/functions.php';

define('ROOT', str_replace('\\', '/', dirname(__DIR__)));

// Work out the URL folder (e.g. /bluehorizon-lines) so links work anywhere.
$script = str_replace('\\', '/', realpath($_SERVER['SCRIPT_FILENAME']));
$relative = substr($script, strlen(ROOT));
define('BASE', rtrim(substr($_SERVER['SCRIPT_NAME'], 0, -strlen($relative)), '/'));

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS'])]);
session_start();

try {
    $db = Database::get();
} catch (PDOException $e) {
    http_response_code(500);
    error_log($e->getMessage());
    exit('<h2>Database connection failed</h2><p>Start MySQL, import <code>database.sql</code> and check <code>config/config.php</code>.</p>');
}
$users = new User($db);
if (empty($_SESSION['user_id'])) {
    $users->loginFromCookie();
}
$currentUser = !empty($_SESSION['user_id'])
    ? $db->one('SELECT * FROM users WHERE id = ?', [$_SESSION['user_id']])
    : null;
