<?php
/* REST API: GET /api/track.php?id=BHL2026000001 */
require __DIR__ . '/../includes/init.php';
header('Content-Type: application/json; charset=utf-8');

function reply(int $code, array $data): never
{
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') reply(405, ['success' => false, 'message' => 'Use GET.']);
$id = strtoupper(input($_GET, 'id'));
if (!preg_match('/^BHL\d{10}$/', $id)) reply(400, ['success' => false, 'message' => 'Enter an ID like BHL2026000001.']);

// Public response: no names, addresses or prices.
$b = $db->one(
    'SELECT b.id, b.tracking_id, b.status, q.quantity, c.name AS container, o.name AS origin, d.name AS destination
     FROM bookings b JOIN quotes q ON q.id = b.quote_id JOIN container_types c ON c.id = q.container_type_id
     JOIN ports o ON o.id = q.origin_port_id JOIN ports d ON d.id = q.destination_port_id
     WHERE b.tracking_id = ?', [$id]);
if (!$b) reply(404, ['success' => false, 'message' => 'No shipment found with that ID.']);

$updates = [];
foreach ($db->all('SELECT * FROM tracking_updates WHERE booking_id = ? ORDER BY created_at, id', [$b['id']]) as $u) {
    $updates[$u['status']] = $u;
}
$steps = $b['status'] === 'Cancelled' ? ['Booked', 'Cancelled'] : STATUSES;
$current = array_search($b['status'], $steps, true);
$timeline = [];
foreach ($steps as $i => $status) {
    $u = $i <= $current ? ($updates[$status] ?? null) : null;
    $timeline[] = [
        'status'   => $status,
        'done'     => $i <= $current,
        'time'     => $u ? date('d M Y, H:i', strtotime($u['created_at'])) : null,
        'location' => $u['location'] ?? null,
        'note'     => $u['note'] ?? null,
    ];
}
unset($b['id']);
reply(200, ['success' => true, 'shipment' => $b, 'timeline' => $timeline]);
