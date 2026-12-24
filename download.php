<?php
/* Serves an uploaded document only to its owner or an admin. */
require __DIR__ . '/includes/init.php';
$user = require_login();
$doc = $db->one('SELECT d.*, b.user_id FROM documents d JOIN bookings b ON b.id = d.booking_id WHERE d.id = ?', [(int) input($_GET, 'id')]);
$path = $doc ? ROOT . '/uploads/' . basename($doc['stored_name']) : '';
if (!$doc || ($doc['user_id'] != $user['id'] && $user['role'] !== 'admin') || !is_file($path)) {
    http_response_code(404);
    exit('File not found.');
}
header('Content-Type: ' . (str_ends_with($path, '.pdf') ? 'application/pdf' : 'image/jpeg'));
header('Content-Disposition: attachment; filename="' . preg_replace('/[^A-Za-z0-9._-]/', '_', $doc['original_name']) . '"');
header('X-Content-Type-Options: nosniff');
header('Content-Length: ' . filesize($path));
readfile($path);
