<?php
/* REST API: POST /api/quote.php with a JSON body. Calculates only, saves nothing. */
require __DIR__ . '/../includes/init.php';
header('Content-Type: application/json; charset=utf-8');

if (!is_post()) {
    http_response_code(405);
    exit(json_encode(['success' => false, 'errors' => ['Use POST.']]));
}
$body = json_decode(file_get_contents('php://input'), true);
if (!is_array($body)) {
    http_response_code(400);
    exit(json_encode(['success' => false, 'errors' => ['Send a JSON body.']]));
}
[$quote, $errors] = (new Quote($db))->calculate($body);
if ($errors) {
    http_response_code(422);
    exit(json_encode(['success' => false, 'errors' => $errors]));
}
echo json_encode(['success' => true, 'quote' => $quote], JSON_UNESCAPED_UNICODE);
